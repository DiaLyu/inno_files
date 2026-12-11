<?php

namespace Comly\ImageConverter\Queue;

use Bitrix\Main\Application;
use Bitrix\Main\DB\Connection;
use Bitrix\Main\Type\DateTime;
use Comly\ImageConverter\Domain\QueueStatus;
use Comly\ImageConverter\Domain\SkipReason;
use Comly\ImageConverter\Domain\TargetFormat;

defined('B_PROLOG_INCLUDED') && B_PROLOG_INCLUDED === true || die();

final class QueueRepository
{
    public const MAX_ATTEMPTS = 3;

    private const INSERT_CHUNK = 500;
    private const CLAIM_RETRIES = 5;

    public function __construct(private readonly ?Connection $connection = null)
    {
    }

    /**
     * Сначала SELECT: INSERT IGNORE на существующей строке всё равно тратит автоинкремент.
     *
     * @param array<string, int|null> $sources путь => ID файла
     * @param TargetFormat[] $formats
     * @param bool $requeueFinished вернуть в работу DONE/SKIPPED
     */
    public function enqueue(array $sources, array $formats, int $priority, bool $requeueFinished = false): void
    {
        if ($sources === [] || $formats === []) {
            return;
        }

        foreach (array_chunk($sources, self::INSERT_CHUNK, true) as $chunk) {
            $this->enqueueChunk($chunk, $formats, $priority, $requeueFinished);
        }
    }

    public function claimNext(string $workerId): ?QueueItem
    {
        $connection = $this->connection();
        $helper = $connection->getSqlHelper();

        for ($try = 0; $try < self::CLAIM_RETRIES; $try++) {
            $row = QueueTable::getList([
                'select' => ['ID', 'FILE_ID', 'SOURCE_PATH', 'TARGET_FORMAT', 'ATTEMPTS'],
                'filter' => ['=STATUS' => QueueStatus::New->value],
                'order' => ['PRIORITY' => 'DESC', 'ID' => 'ASC'],
                'limit' => 1,
            ])->fetch();

            if (!$row) {
                return null;
            }

            $connection->queryExecute(
                'UPDATE ' . $helper->quote(QueueTable::getTableName())
                . " SET STATUS = '" . QueueStatus::Processing->value . "'"
                . ', LOCKED_AT = ' . $helper->getCurrentDateTimeFunction()
                . ', UPDATED_AT = ' . $helper->getCurrentDateTimeFunction()
                . ", LOCKED_BY = '" . $helper->forSql($workerId, 64) . "'"
                . ' WHERE ID = ' . (int) $row['ID'] . " AND STATUS = '" . QueueStatus::New->value . "'"
            );

            if ($connection->getAffectedRowsCount() === 1) {
                return QueueItem::fromRow($row);
            }
        }

        return null;
    }

    public function complete(QueueItem $item, int $sourceSize, int $resultSize, ?string $backupPath = null): void
    {
        $this->finish($item, QueueStatus::Done, [
            'SOURCE_SIZE' => $sourceSize,
            'RESULT_SIZE' => $resultSize,
            'BACKUP_PATH' => $backupPath,
            'ERROR' => null,
        ]);
    }

    public function skip(QueueItem $item, SkipReason $reason, ?int $sourceSize = null, ?int $resultSize = null): void
    {
        $this->finish($item, QueueStatus::Skipped, [
            'SOURCE_SIZE' => $sourceSize,
            'RESULT_SIZE' => $resultSize,
            'ERROR' => $reason->value,
        ]);
    }

    /**
     * @return bool true, если попытки исчерпаны
     */
    public function fail(QueueItem $item, string $message): bool
    {
        $attempts = $item->attempts + 1;
        $exhausted = $attempts >= self::MAX_ATTEMPTS;

        $this->finish($item, $exhausted ? QueueStatus::Error : QueueStatus::New, [
            'ATTEMPTS' => $attempts,
            'PRIORITY' => 0,
            'ERROR' => mb_substr($message, 0, 2000),
        ]);

        return $exhausted;
    }

    /**
     * Задачи, оставшиеся в PROCESSING после падения воркера.
     */
    public function releaseStale(int $olderThanSeconds): int
    {
        $helper = $this->connection()->getSqlHelper();

        return $this->updateWhere(
            ['STATUS' => QueueStatus::New->value, 'LOCKED_AT' => null, 'LOCKED_BY' => null],
            "STATUS = '" . QueueStatus::Processing->value . "' AND LOCKED_AT < "
            . $helper->addSecondsToDateTime(-abs($olderThanSeconds))
        );
    }

    /**
     * @param int[]|null $ids null - все
     */
    public function retryErrors(?array $ids = null): int
    {
        $where = "STATUS = '" . QueueStatus::Error->value . "'";

        if ($ids !== null) {
            if ($ids === []) {
                return 0;
            }

            $where .= ' AND ' . $this->inClause('ID', array_map('intval', $ids));
        }

        return $this->updateWhere(
            ['STATUS' => QueueStatus::New->value, 'ATTEMPTS' => 0, 'ERROR' => null, 'LOCKED_AT' => null, 'LOCKED_BY' => null],
            $where
        );
    }

    /**
     * @param int[] $ids
     */
    public function deleteByIds(array $ids): void
    {
        if ($ids !== []) {
            $this->deleteWhere($this->inClause('ID', array_map('intval', $ids)));
        }
    }

    public function deleteByFileId(int $fileId): void
    {
        $this->deleteWhere('FILE_ID = ' . $fileId);
    }

    /**
     * Удаляет задачи, у которых нет исходника. Задачи с backup (режим замены) не трогает:
     * там исходник перенесён намеренно, а строка нужна для восстановления.
     *
     * @param callable(string): bool $sourceExists
     * @param int $afterId продолжить после этой задачи
     * @return array{removed: int, lastId: int, finished: bool}
     */
    public function pruneMissingSources(callable $sourceExists, ?float $deadline = null, int $afterId = 0): array
    {
        $removed = 0;
        $lastId = $afterId;

        do {
            $rows = QueueTable::getList([
                'select' => ['ID', 'SOURCE_PATH'],
                'filter' => ['>ID' => $lastId, '=BACKUP_PATH' => null],
                'order' => ['ID' => 'ASC'],
                'limit' => self::INSERT_CHUNK,
            ])->fetchAll();

            $missing = [];

            foreach ($rows as $row) {
                $lastId = (int) $row['ID'];

                if (!$sourceExists((string) $row['SOURCE_PATH'])) {
                    $missing[] = $lastId;
                }
            }

            $this->deleteByIds($missing);
            $removed += count($missing);
            $finished = count($rows) < self::INSERT_CHUNK;
        } while (!$finished && ($deadline === null || microtime(true) < $deadline));

        return ['removed' => $removed, 'lastId' => $lastId, 'finished' => $finished];
    }

    /**
     * Очищает очередь, кроме задач с backup.
     */
    public function deleteAllWithoutBackup(): int
    {
        $count = (int) QueueTable::getCount(['=BACKUP_PATH' => null]);
        $this->deleteWhere('BACKUP_PATH IS NULL');

        return $count;
    }

    public function findBackup(int $id): ?array
    {
        $row = QueueTable::getList([
            'select' => ['ID', 'FILE_ID', 'SOURCE_PATH', 'TARGET_FORMAT', 'BACKUP_PATH'],
            'filter' => ['=ID' => $id, '=STATUS' => QueueStatus::Done->value, '!=BACKUP_PATH' => null],
        ])->fetch();

        return $row ?: null;
    }

    public function markRestored(int $id): void
    {
        QueueTable::update($id, [
            'STATUS' => QueueStatus::Skipped->value,
            'BACKUP_PATH' => null,
            'ERROR' => SkipReason::Restored->value,
            'UPDATED_AT' => new DateTime(),
        ]);
    }

    /**
     * @return array{counts: array<string, int>, saved_bytes: int}
     */
    public function statistics(): array
    {
        $connection = $this->connection();
        $table = $connection->getSqlHelper()->quote(QueueTable::getTableName());
        $counts = array_fill_keys(array_map(static fn (QueueStatus $status): string => $status->value, QueueStatus::cases()), 0);
        $rows = $connection->query('SELECT STATUS, COUNT(*) AS CNT FROM ' . $table . ' GROUP BY STATUS');

        while ($row = $rows->fetch()) {
            $counts[$row['STATUS']] = (int) $row['CNT'];
        }

        $saved = (int) $connection->queryScalar(
            'SELECT SUM(SOURCE_SIZE - RESULT_SIZE) FROM ' . $table
            . " WHERE STATUS = '" . QueueStatus::Done->value . "' AND RESULT_SIZE IS NOT NULL"
        );

        return ['counts' => $counts, 'saved_bytes' => max(0, $saved)];
    }

    /**
     * @param array<string, int|null> $sources
     * @param TargetFormat[] $formats
     */
    private function enqueueChunk(array $sources, array $formats, int $priority, bool $requeueFinished): void
    {
        $hashes = [];

        foreach (array_keys($sources) as $path) {
            $hashes[QueueTable::hashPath((string) $path)] = (string) $path;
        }

        $existing = [];
        $finishedIds = [];
        $rows = QueueTable::getList([
            'select' => ['ID', 'PATH_HASH', 'TARGET_FORMAT', 'STATUS'],
            'filter' => ['@PATH_HASH' => array_keys($hashes)],
        ]);

        while ($row = $rows->fetch()) {
            $existing[$row['PATH_HASH'] . '|' . $row['TARGET_FORMAT']] = true;

            if ($requeueFinished && in_array($row['STATUS'], [QueueStatus::Done->value, QueueStatus::Skipped->value], true)) {
                $finishedIds[] = (int) $row['ID'];
            }
        }

        $connection = $this->connection();
        $helper = $connection->getSqlHelper();
        $now = $helper->getCurrentDateTimeFunction();
        $values = [];

        foreach ($hashes as $hash => $path) {
            foreach ($formats as $format) {
                if (isset($existing[$hash . '|' . $format->value])) {
                    continue;
                }

                $fileId = (int) $sources[$path];
                $values[] = '(' . implode(', ', [
                    $fileId > 0 ? $fileId : 'NULL',
                    "'" . $helper->forSql($path) . "'",
                    "'" . $hash . "'",
                    "'" . $format->value . "'",
                    "'" . QueueStatus::New->value . "'",
                    $priority,
                    $now,
                    $now,
                ]) . ')';
            }
        }

        if ($values !== []) {
            // IGNORE на случай гонки между SELECT и INSERT.
            $connection->queryExecute($helper->getInsertIgnore(
                QueueTable::getTableName(),
                ' (FILE_ID, SOURCE_PATH, PATH_HASH, TARGET_FORMAT, STATUS, PRIORITY, CREATED_AT, UPDATED_AT) ',
                ' VALUES ' . implode(', ', $values)
            ));
        }

        if ($finishedIds !== []) {
            $this->updateWhere(
                ['STATUS' => QueueStatus::New->value, 'PRIORITY' => $priority, 'ATTEMPTS' => 0, 'ERROR' => null],
                $this->inClause('ID', $finishedIds)
            );
        }
    }

    private function finish(QueueItem $item, QueueStatus $status, array $fields): void
    {
        QueueTable::update($item->id, $fields + [
            'STATUS' => $status->value,
            'LOCKED_AT' => null,
            'LOCKED_BY' => null,
            'UPDATED_AT' => new DateTime(),
        ]);
    }

    private function updateWhere(array $fields, string $where): int
    {
        $connection = $this->connection();
        $helper = $connection->getSqlHelper();
        $fields['UPDATED_AT'] = new DateTime();
        [$set] = $helper->prepareUpdate(QueueTable::getTableName(), $fields);

        $connection->queryExecute('UPDATE ' . $helper->quote(QueueTable::getTableName()) . ' SET ' . $set . ' WHERE ' . $where);

        return $connection->getAffectedRowsCount();
    }

    private function deleteWhere(string $where): void
    {
        $connection = $this->connection();
        $connection->queryExecute('DELETE FROM ' . $connection->getSqlHelper()->quote(QueueTable::getTableName()) . ' WHERE ' . $where);
    }

    /**
     * @param array<int|string> $values
     */
    private function inClause(string $column, array $values): string
    {
        $helper = $this->connection()->getSqlHelper();
        $quoted = array_map(
            static fn ($value): string => is_int($value) ? (string) $value : "'" . $helper->forSql((string) $value) . "'",
            array_values(array_unique($values))
        );

        return $column . ' IN (' . implode(', ', $quoted) . ')';
    }

    private function connection(): Connection
    {
        return $this->connection ?? Application::getConnection();
    }
}
