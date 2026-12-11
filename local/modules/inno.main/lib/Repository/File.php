<?php

namespace Inno\Main\Repository;

use Bitrix\Main\ArgumentException;
use Bitrix\Main\EO_File;
use Bitrix\Main\FileTable;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\SystemException;

class File
{

    /**
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     */
    public function getPathByFileId(int $detailImageId): ?string
    {
        $fileResult = FileTable::getById($detailImageId);
        if ($fileResult->getSelectedRowsCount() > 0) {
            return $this->getPathByFile($fileResult->fetchObject());
        }
        return null;
    }

    public function getPathByFile(EO_File $file): string
    {
        return $this->fileBuildPath('/upload', $file->getSubdir(), $file->getFileName());
    }

    public function fileBuildPath(...$segments): string
    {
        return join(DIRECTORY_SEPARATOR, $segments);
    }
}