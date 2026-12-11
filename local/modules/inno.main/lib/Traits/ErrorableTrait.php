<?php

namespace Inno\Main\Traits;

trait ErrorableTrait
{
    /**
     * Пулл ошибок
     * @var array
     */
    protected array $error = [];

    /**
     * Добавляет в пулл ошибок ошибки из массива. Ключи массива являются кодами ошибок.
     * @param array $errors
     * @return void
     */
    protected function addErrorsFromArray(array $errors)
    {
        foreach ($errors as $code => $error) {
            $this->addError($code, $error);
        }
    }

    /**
     * Добавляет ошибку $message с кодом $code в пулл ошибок
     * @param $code
     * @param $message
     * @return void
     */
    protected function addError($code, $message)
    {
        $this->error[$code] = $message;
    }

    /**
     * Возвращает пулл ошибок
     * @return array
     */
    public function getError(): array
    {
        return $this->error;
    }

    /**
     * Заменяет пулл ошибок на новый
     * @param array $error
     */
    private function setError(array $error): void
    {
        $this->error = $error;
    }
}