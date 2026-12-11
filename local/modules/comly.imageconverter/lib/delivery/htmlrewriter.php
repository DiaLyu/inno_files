<?php

namespace Comly\ImageConverter\Delivery;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Подменяет ссылки на JPEG/PNG ссылками на варианты.
 *
 * <meta> не трогаем: og:image с WebP понимают не все соцсети. По той же причине не трогаем
 * <link> с иконками и image_src: apple-touch-icon по требованиям Apple должен быть PNG.
 *
 * Результат тот же, что у одного выражения
 *   ~<meta\b[^>]*+>|<link\b(?=[^>]*ICON_REL)[^>]*+>|(?<=["'(\s,=])(?:(?:https?:)?//host(?::\d+)?)?/[^"'\s()<>,?#]{1,512}?\.(?:jpe?g|png)(?=[?#"'\s),<>]|$)~i,
 * где ICON_REL — ICON_REL_PATTERN,
 * но поиск идёт от расширения файла. Выражение пробует каждую позицию после «=» и на длинном
 * пользовательском тексте без PCRE JIT (на BitrixVM pcre.jit=0) тратит секунды; здесь время линейное.
 *
 * Ссылка не может содержать символы-разделители, поэтому она целиком лежит внутри «слова» —
 * отрезка без разделителей — и заканчивается на конце этого слова, где стоит расширение.
 */
final class HtmlRewriter
{
    /** Расширение в конце слова, за которым идёт допустимый символ. Ищется по литералу, быстро и без JIT. */
    private const EXTENSION_PATTERN = <<<'REGEX'
        ~\.(?:jpe?g|png)(?=[?#"'\s),<>]|$)~i
        REGEX;

    /** Хвост текста без разделителей; применяется к перевёрнутой строке, поэтому якорь в начале. */
    private const REVERSED_WORD_PATTERN = <<<'REGEX'
        ~^[^"'\s()<>,?#]*+~
        REGEX;

    /** С какого окна начинать поиск начала слова; окно удваивается, пока начало не найдено. */
    private const WORD_WINDOW = 256;

    /** Символ, после которого может начинаться ссылка в начале слова. */
    private const WORD_BOUNDARY_PATTERN = '~\G["\'(\s,]~';

    private const ORIGIN_PATTERN = '~\G(?:https?:)?//([a-z0-9.\-]+(?::\d+)?)~i';

    private const PROTECTED_TAG_PATTERN = '~<(?:meta|link)\b~i';

    private const META_PATTERN = '~<meta\b~i';

    /** Атрибут rel со значением icon, apple-touch-icon, mask-icon, image_src и т. п. */
    private const ICON_REL_PATTERN = <<<'REGEX'
        ~\srel\s*+=\s*+(?:"[^">]*|'[^'>]*|[^\s"'>]*)\b(?:icon|image_src)\b~i
        REGEX;

    /** Сколько символов пути допускается между первым «/» и расширением. */
    private const MAX_PATH_BODY = 512;

    /**
     * @param string $variantRoot URL-префикс каталога вариантов, например /upload/comly.imageconverter/variants
     * @param string[] $ownHosts хосты, абсолютные ссылки на которые считаются своими
     */
    public function __construct(
        private readonly VariantResolverInterface $resolver,
        private readonly string $variantRoot,
        private readonly array $ownHosts,
    ) {
    }

    public function rewrite(string $html): string
    {
        if (!preg_match_all(self::EXTENSION_PATTERN, $html, $extensions, PREG_OFFSET_CAPTURE)) {
            // Нет ссылок на картинки или ошибка PCRE: отдаём страницу как есть.
            return $html;
        }

        $protectedTags = $this->protectedTagRanges($html);
        $tagIndex = 0;
        $tagCount = count($protectedTags);
        $hosts = array_map('strtolower', $this->ownHosts);
        $resolved = [];
        $result = '';
        $copiedUpTo = 0;

        foreach ($extensions[0] as [$extension, $extensionStart]) {
            $end = $extensionStart + strlen($extension);
            $start = $this->wordStart($html, $end);

            if ($start === null) {
                return $html;
            }

            $word = substr($html, $start, $end - $start);

            while ($tagIndex < $tagCount && $protectedTags[$tagIndex][1] <= $start) {
                $tagIndex++;
            }

            // Слово не содержит «<» и «>», поэтому оно либо целиком внутри защищённого тега, либо вне.
            if ($tagIndex < $tagCount && $protectedTags[$tagIndex][0] < $end) {
                continue;
            }

            $link = $this->findLink($html, $word, $start, $end);

            if ($link === null) {
                continue;
            }

            [$linkStart, $origin, $host, $urlPath] = $link;

            if ($host !== '' && !in_array(strtolower($host), $hosts, true)) {
                continue;
            }

            if (!array_key_exists($urlPath, $resolved)) {
                $resolved[$urlPath] = $this->resolver->resolve(rawurldecode($urlPath));
            }

            $format = $resolved[$urlPath];

            if ($format === null) {
                continue;
            }

            $result .= substr($html, $copiedUpTo, $linkStart - $copiedUpTo)
                . $origin . $this->variantRoot . $urlPath . '.' . $format->extension();
            $copiedUpTo = $end;
        }

        return $copiedUpTo === 0 ? $html : $result . substr($html, $copiedUpTo);
    }

    /**
     * Самая левая ссылка внутри слова: в начале слова или сразу после «=».
     *
     * @return array{int, string, string, string}|null [начало, origin, host, путь]
     */
    private function findLink(string $html, string $word, int $start, int $end): ?array
    {
        $extensionLength = strcasecmp(substr($word, -5), '.jpeg') === 0 ? 5 : 4;

        if ($start > 0 && preg_match(self::WORD_BOUNDARY_PATTERN, $html, $unused, 0, $start - 1)) {
            $link = $this->linkAt($html, $start, $end, $extensionLength);

            if ($link !== null) {
                return $link;
            }
        }

        $offset = 0;

        while (($equals = strpos($word, '=', $offset)) !== false) {
            $offset = $equals + 1;

            if ($offset < strlen($word)) {
                $link = $this->linkAt($html, $start + $offset, $end, $extensionLength);

                if ($link !== null) {
                    return $link;
                }
            }
        }

        return null;
    }

    /**
     * Ссылка, которая начинается в $position и заканчивается в $end.
     *
     * @return array{int, string, string, string}|null
     */
    private function linkAt(string $html, int $position, int $end, int $extensionLength): ?array
    {
        $first = $html[$position];
        $mayHaveOrigin = $first === 'h' || $first === 'H' || ($first === '/' && ($html[$position + 1] ?? '') === '/');

        if ($mayHaveOrigin && preg_match(self::ORIGIN_PATTERN, $html, $origin, 0, $position)) {
            $pathStart = $position + strlen($origin[0]);

            if ($pathStart < $end && $html[$pathStart] === '/' && $this->pathFits($end - $pathStart, $extensionLength)) {
                return [$position, $origin[0], $origin[1], substr($html, $pathStart, $end - $pathStart)];
            }
        }

        if ($first === '/' && $this->pathFits($end - $position, $extensionLength)) {
            return [$position, '', '', substr($html, $position, $end - $position)];
        }

        return null;
    }

    /**
     * Начало слова, которое заканчивается в $end; null — ошибка PCRE.
     * Слова с расширением на конце не пересекаются, поэтому общее время линейное.
     */
    private function wordStart(string $html, int $end): ?int
    {
        for ($window = self::WORD_WINDOW; ; $window *= 2) {
            $from = max(0, $end - $window);

            if (!preg_match(self::REVERSED_WORD_PATTERN, strrev(substr($html, $from, $end - $from)), $tail)) {
                return null;
            }

            $length = strlen($tail[0]);

            if ($length < $end - $from || $from === 0) {
                return $end - $length;
            }
        }
    }

    private function pathFits(int $pathLength, int $extensionLength): bool
    {
        $body = $pathLength - 1 - $extensionLength;

        return $body >= 1 && $body <= self::MAX_PATH_BODY;
    }

    /**
     * Теги <meta> и <link> с иконкой как отрезки [начало, конец).
     *
     * Все теги до одного «>» заканчиваются на нём, поэтому такой участок разбирается один раз:
     * защищён он с первого тега, если это <meta> или <link> с иконкой. Иконка ищется от первого
     * тега до «>», и если её нет там, её нет и у следующих <link> участка; тогда участок защищён
     * с первого <meta> в нём. Так время остаётся линейным.
     *
     * @return list<array{int, int}>
     */
    private function protectedTagRanges(string $html): array
    {
        $ranges = [];
        $offset = 0;

        while (preg_match(self::PROTECTED_TAG_PATTERN, $html, $match, PREG_OFFSET_CAPTURE, $offset)) {
            $tagStart = $match[0][1];
            $close = strpos($html, '>', $tagStart);

            // Без «>» не закрыт ни этот тег, ни любой следующий.
            if ($close === false) {
                break;
            }

            $segment = substr($html, $tagStart, $close - $tagStart);

            if (strncasecmp($segment, '<meta', 5) === 0 || preg_match(self::ICON_REL_PATTERN, $segment)) {
                $ranges[] = [$tagStart, $close + 1];
            } elseif (preg_match(self::META_PATTERN, $segment, $meta, PREG_OFFSET_CAPTURE, 1)) {
                $ranges[] = [$tagStart + $meta[0][1], $close + 1];
            }

            $offset = $close + 1;
        }

        return $ranges;
    }
}
