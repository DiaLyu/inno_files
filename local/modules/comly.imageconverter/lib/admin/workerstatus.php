<?php

namespace Comly\ImageConverter\Admin;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Type\DateTime;
use Comly\ImageConverter\Environment\CronCommand;
use Comly\ImageConverter\Config\Settings;
use Comly\ImageConverter\Worker\Heartbeat;
use Comly\ImageConverter\Worker\RunProfile;
use Comly\ImageConverter\Worker\RunReport;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

Loc::loadMessages(__FILE__);

/**
 * Сообщение о состоянии воркера на страницах настроек и очереди.
 */
final class WorkerStatus
{
    public function __construct(
        private readonly Heartbeat $heartbeat,
        private readonly CronCommand $cronCommand,
    ) {
    }

    public function show(Settings $settings): void
    {
        if (!$settings->enabled) {
            return;
        }

        $last = $this->heartbeat->last();

        if ($last === null || !$this->heartbeat->isAlive()) {
            \CAdminMessage::ShowMessage([
                'TYPE' => 'ERROR',
                'MESSAGE' => Loc::getMessage('COMLY_IMAGECONVERTER_WORKER_DOWN_TITLE'),
                'DETAILS' => ($last === null
                        ? Loc::getMessage('COMLY_IMAGECONVERTER_WORKER_NEVER')
                        : Loc::getMessage('COMLY_IMAGECONVERTER_WORKER_STALE', [
                            '#TIME#' => $this->formatTime((int) $last['time']),
                            '#MINUTES#' => (int) floor((time() - (int) $last['time']) / 60),
                        ]))
                    . '<br>' . Loc::getMessage('COMLY_IMAGECONVERTER_WORKER_CONSEQUENCES')
                    . '<br>' . $this->cronCommand->installHint()
                    . '<div style="margin-top:6px;padding:6px 8px;background:rgba(255,255,255,.6);font-family:monospace;'
                    . 'font-size:12px;white-space:pre-wrap;overflow-wrap:anywhere;word-break:break-all">'
                    . htmlspecialcharsbx($this->cronCommand->line(RunProfile::Normal) . "\n" . $this->cronCommand->line(RunProfile::Bulk))
                    . '</div>',
                'HTML' => true,
            ]);

            return;
        }

        $isProblem = $last['status'] === RunReport::STATUS_NO_ENGINE;

        \CAdminMessage::ShowMessage([
            'TYPE' => $isProblem ? 'ERROR' : 'OK',
            'MESSAGE' => Loc::getMessage('COMLY_IMAGECONVERTER_WORKER_ALIVE', [
                '#TIME#' => $this->formatTime((int) $last['time']),
            ]),
            'DETAILS' => Loc::getMessage('COMLY_IMAGECONVERTER_WORKER_RESULT_' . strtoupper((string) $last['status']), [
                '#PROCESSED#' => (int) ($last['processed'] ?? 0),
                '#SKIPPED#' => (int) ($last['skipped'] ?? 0),
                '#FAILED#' => (int) ($last['failed'] ?? 0),
                '#MESSAGE#' => htmlspecialcharsbx((string) ($last['message'] ?? '')),
            ]),
            'HTML' => true,
        ]);
    }

    private function formatTime(int $timestamp): string
    {
        return DateTime::createFromTimestamp($timestamp)->toString();
    }
}
