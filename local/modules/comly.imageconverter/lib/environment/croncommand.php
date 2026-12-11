<?php

namespace Comly\ImageConverter\Environment;

use Bitrix\Main\Localization\Loc;
use Comly\ImageConverter\Config\Paths;
use Comly\ImageConverter\Worker\RunProfile;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

Loc::loadMessages(__FILE__);

/**
 * Строки cron для текущего сайта: пути, PHP и пользователь берутся с сервера, где открыта страница.
 */
final class CronCommand
{
    private const SCHEDULE = [
        'normal' => '* * * * *',
        'bulk' => '*/2 1-6 * * *',
    ];

    public function __construct(private readonly Paths $paths)
    {
    }

    public function line(RunProfile $profile): string
    {
        return self::SCHEDULE[$profile->value]
            . ' flock -n ' . $this->paths->workerLockFile()
            . ' nice -n 15 ionice -c3 ' . $this->command('run ' . $profile->value)
            . ' >/dev/null 2>&1';
    }

    public function command(string $arguments): string
    {
        return $this->phpBinary() . ' -f ' . $this->workerPath() . ' ' . $arguments;
    }

    /**
     * CLI той же сборки, что и сайт: у cron свой PATH, и «php» там может оказаться другой версии.
     */
    public function phpBinary(): string
    {
        $cli = PHP_BINDIR . '/php';

        return @is_file($cli) && @is_executable($cli) ? $cli : 'php';
    }

    /**
     * Пользователь, от которого работает сайт; null, если у UID нет имени (например, в docker).
     */
    public function siteUser(): ?string
    {
        return ProcessUser::name($this->siteUid());
    }

    public function siteUid(): int
    {
        return ProcessUser::uid();
    }

    /**
     * HTML-подсказка, куда добавить строки.
     */
    public function installHint(): string
    {
        $user = $this->siteUser();

        return $user !== null
            ? (string) Loc::getMessage('COMLY_IMAGECONVERTER_CRON_HOW_USER', ['#COMMAND#' => 'crontab -u ' . htmlspecialcharsbx($user) . ' -e'])
            : (string) Loc::getMessage('COMLY_IMAGECONVERTER_CRON_HOW_UID', ['#UID#' => $this->siteUid()]);
    }

    private function workerPath(): string
    {
        return $this->paths->documentRoot . getLocalPath('modules/comly.imageconverter/tools/worker.php');
    }
}
