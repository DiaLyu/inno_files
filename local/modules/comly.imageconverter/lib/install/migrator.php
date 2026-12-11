<?php

namespace Comly\ImageConverter\Install;

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\EventManager;
use Comly\ImageConverter\Config\Paths;
use Comly\ImageConverter\ErrorLogger;
use Comly\ImageConverter\Module;
use Comly\ImageConverter\Queue\QueueTable;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

/**
 * Установка и обновление (таблица, события, файлы админки).
 * Для модулей из /local Битрикс updater не запускает, поэтому миграция идёт из include.php.
 * Шаги можно выполнять повторно.
 */
final class Migrator
{
    /**
     * Увеличивать при изменении таблицы, событий или файлов в install/.
     *
     * 1 - 0.1.x
     * 2 - 1.0
     * 3 - 1.1.1, новая заглушка в /bitrix/admin
     * 4 - 1.2.0, обновлена заглушка в /bitrix/admin
     */
    public const SCHEMA_VERSION = 4;

    /**
     * Контрольная сумма install/admin/*.php, её сверяет InstallFilesTest.
     * При изменении этих файлов обновить сумму и увеличить SCHEMA_VERSION.
     */
    public const ADMIN_FILES_HASH = '382a17352c326f728fbd0a4ccd6dab14';

    public const EVENTS = [
        ['main', 'OnAfterFileSave', 'Comly\\ImageConverter\\Event\\FileHandler', 'onAfterFileSave', 100],
        ['main', 'OnAfterResizeImage', 'Comly\\ImageConverter\\Event\\FileHandler', 'onAfterResizeImage', 100],
        ['main', 'OnFileDelete', 'Comly\\ImageConverter\\Event\\FileHandler', 'onFileDelete', 100],
        ['main', 'OnEndBufferContent', 'Comly\\ImageConverter\\Delivery\\ContentHandler', 'onEndBufferContent', 1000],
    ];

    private const LEGACY_EVENTS = [
        ['main', 'OnAfterFileSave', 'Comly\\ImageConverter\\Event\\FileSaveHandler', 'onAfterFileSave'],
    ];

    public const ADMIN_PAGES = ['comly_imageconverter_queue.php'];

    private const VERSION_OPTION = 'schema_version';
    private const LOCK_NAME = 'comly_imageconverter_migrate';

    public static function isUpToDate(): bool
    {
        return (int) Option::get(Module::ID, self::VERSION_OPTION, '0') >= self::SCHEMA_VERSION;
    }

    /**
     * Ошибки пишутся в журнал событий, хит не прерывается.
     */
    public static function upgradeIfNeeded(): void
    {
        if (self::isUpToDate()) {
            return;
        }

        try {
            (new self())->migrate();
        } catch (\Throwable $exception) {
            ErrorLogger::log('MIGRATION', $exception);
        }
    }

    public function migrate(): void
    {
        $connection = Application::getConnection();

        if (!$connection->lock(self::LOCK_NAME, 0)) {
            return;
        }

        try {
            if (self::isUpToDate()) {
                return;
            }

            $this->migrateTable();
            $this->syncEvents();
            $this->installFiles();
            $this->removeLegacyResults();

            Option::set(Module::ID, self::VERSION_OPTION, (string) self::SCHEMA_VERSION);
        } finally {
            $connection->unlock(self::LOCK_NAME);
        }
    }

    public function uninstall(bool $keepData): void
    {
        $this->unregisterEvents();
        $this->removeFiles();

        if (!$keepData) {
            $this->dropData();
        }
    }

    public function unregisterEvents(): void
    {
        $eventManager = EventManager::getInstance();

        foreach (array_merge(self::EVENTS, self::LEGACY_EVENTS) as [$module, $event, $class, $method]) {
            $eventManager->unRegisterEventHandler($module, $event, Module::ID, $class, $method);
        }
    }

    public function removeFiles(): void
    {
        foreach (self::ADMIN_PAGES as $page) {
            DeleteDirFilesEx('/bitrix/admin/' . $page);
        }
    }

    /**
     * Файлы в upload (варианты, backup) не удаляются.
     */
    public function dropData(): void
    {
        $connection = Application::getConnection();

        if ($connection->isTableExists(QueueTable::getTableName())) {
            $connection->dropTable(QueueTable::getTableName());
        }

        Option::delete(Module::ID);
    }

    private function migrateTable(): void
    {
        $connection = Application::getConnection();
        $table = QueueTable::getTableName();

        if ($connection->isTableExists($table) && $connection->getTableField($table, 'PATH_HASH') === null) {
            // Таблица 0.1.x несовместима, пересоздаём.
            $connection->dropTable($table);
            $connection->clearCaches();
            Option::set(Module::ID, 'archive_cursor', '0');
        }

        if (!$connection->isTableExists($table)) {
            QueueTable::getEntity()->createDbTable();
            $connection->clearCaches();
        }

        $indexes = [
            'ux_comly_ic_path' => [['PATH_HASH', 'TARGET_FORMAT'], $connection::INDEX_UNIQUE],
            'ix_comly_ic_status' => [['STATUS', 'PRIORITY', 'ID'], null],
            'ix_comly_ic_file' => [['FILE_ID'], null],
        ];

        foreach ($indexes as $name => [$columns, $type]) {
            if (!$connection->isIndexExists($table, $columns)) {
                $connection->createIndex($table, $name, $columns, null, $type);
            }
        }
    }

    private function syncEvents(): void
    {
        $eventManager = EventManager::getInstance();

        foreach (self::LEGACY_EVENTS as [$module, $event, $class, $method]) {
            $eventManager->unRegisterEventHandler($module, $event, Module::ID, $class, $method);
        }

        foreach (self::EVENTS as [$module, $event, $class, $method, $sort]) {
            $eventManager->registerEventHandler($module, $event, Module::ID, $class, $method, $sort);
        }
    }

    private function installFiles(): void
    {
        $source = Application::getDocumentRoot() . getLocalPath('modules/' . Module::ID . '/install/admin');

        foreach (self::ADMIN_PAGES as $page) {
            CopyDirFiles($source . '/' . $page, Application::getDocumentRoot() . '/bitrix/admin/' . $page, true);
        }
    }

    /**
     * Результаты 0.1.x: upload/comly.imageconverter/<xx>/<sha256>.webp
     */
    private function removeLegacyResults(): void
    {
        $root = Application::getDocumentRoot() . Paths::fromEnvironment()->moduleDirectory();

        foreach (glob($root . '[0-9a-f][0-9a-f]', GLOB_ONLYDIR) ?: [] as $directory) {
            // GLOB_BRACE нет в musl (Alpine).
            foreach (glob($directory . '/*') ?: [] as $file) {
                if (preg_match('~/[0-9a-f]{64}\.(webp|avif)(\.[0-9a-f]+\.tmp)?$~', $file)) {
                    @unlink($file);
                }
            }

            @rmdir($directory);
        }
    }
}
