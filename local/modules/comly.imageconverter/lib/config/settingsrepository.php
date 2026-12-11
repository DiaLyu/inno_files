<?php

namespace Comly\ImageConverter\Config;

use Bitrix\Main\Config\Option;
use Comly\ImageConverter\Exception\SettingsValidationException;
use Comly\ImageConverter\Module;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

final class SettingsRepository
{
    private const SERVICE_OPTIONS = ['archive_cursor', 'worker_heartbeat', 'prune_cursor', 'prune_finished_at'];

    private ?Settings $settings = null;

    /**
     * При битых значениях в b_option возвращает настройки по умолчанию с выключенной обработкой.
     */
    public function get(): Settings
    {
        if ($this->settings !== null) {
            return $this->settings;
        }

        try {
            $this->settings = Settings::fromArray($this->rawValues());
        } catch (SettingsValidationException) {
            $this->settings = Settings::fromArray(['enabled' => 'N', 'delivery_enabled' => 'N'] + Option::getDefaults(Module::ID));
        }

        return $this->settings;
    }

    /**
     * @throws SettingsValidationException
     */
    public function save(array $values): Settings
    {
        $settings = Settings::fromArray($values + $this->rawValues());

        foreach ($settings->toArray() as $name => $value) {
            Option::set(Module::ID, $name, $value);
        }

        return $this->settings = $settings;
    }

    /**
     * Сбрасывает настройки, служебные опции (курсоры архива и уборки, heartbeat) сохраняет.
     */
    public function restoreDefaults(): void
    {
        $service = [];

        foreach (self::SERVICE_OPTIONS as $name) {
            $service[$name] = Option::get(Module::ID, $name, '');
        }

        Option::delete(Module::ID);

        foreach ($service as $name => $value) {
            if ($value !== '') {
                Option::set(Module::ID, $name, $value);
            }
        }

        $this->settings = null;
    }

    public function getArchiveCursor(): int
    {
        return (int) Option::get(Module::ID, 'archive_cursor', '0');
    }

    public function setArchiveCursor(int $fileId): void
    {
        Option::set(Module::ID, 'archive_cursor', (string) max(0, $fileId));
    }

    /**
     * @return array<string, string>
     */
    private function rawValues(): array
    {
        return Option::getForModule(Module::ID) + Option::getDefaults(Module::ID);
    }
}
