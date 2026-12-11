<?php

namespace Comly\ImageConverter\Queue;

use Bitrix\Main\Config\Option;
use Comly\ImageConverter\Module;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Убирает из очереди задачи, исходник которых удалён в обход Битрикса (например, очищен resize_cache).
 * Работает порциями с продолжением по курсору; полный проход не чаще, чем раз в INTERVAL_SECONDS.
 * Если картинку создадут заново, она снова попадёт в очередь через события или показ на странице.
 */
final class StaleTaskPruner
{
    public const CURSOR_OPTION = 'prune_cursor';
    public const FINISHED_OPTION = 'prune_finished_at';

    /** Меньше суток, чтобы проход не сдвигался за ночное окно воркера. */
    private const INTERVAL_SECONDS = 20 * 3600;

    public function __construct(
        private readonly string $documentRoot,
        private readonly string $uploadDirectory,
        private readonly QueueRepository $queue,
    ) {
    }

    /**
     * @return int сколько задач удалено
     */
    public function prune(float $deadline): int
    {
        if (time() - (int) Option::get(Module::ID, self::FINISHED_OPTION, '0') < self::INTERVAL_SECONDS) {
            return 0;
        }

        // Каталог загрузок недоступен (например, отвалилось сетевое хранилище): исходники «пропали» все сразу.
        if (!is_dir($this->documentRoot . '/' . $this->uploadDirectory)) {
            return 0;
        }

        $result = $this->queue->pruneMissingSources(
            fn (string $path): bool => is_file($this->documentRoot . $path),
            $deadline,
            (int) Option::get(Module::ID, self::CURSOR_OPTION, '0')
        );

        if ($result['finished']) {
            Option::set(Module::ID, self::CURSOR_OPTION, '0');
            Option::set(Module::ID, self::FINISHED_OPTION, (string) time());
        } else {
            Option::set(Module::ID, self::CURSOR_OPTION, (string) $result['lastId']);
        }

        return $result['removed'];
    }
}
