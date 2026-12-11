<?php
use \Bitrix\Main\Loader;
use \Bitrix\Main\Application;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

class ExampleCompSimple extends CBitrixComponent
{
    /**
     * Component constructor.
     * @param CBitrixComponent | null $component
     */
    public function __construct($component = null)
    {
        parent::__construct($component);
    }

    /**
     * Проверка наличия модулей требуемых для работы компонента
     * @return bool
     * @throws Exception
     */
    private function _checkModules()
    {
        //if (!Loader::includeModule('iblock')
        //    || !Loader::includeModule('sale')
        //) {
        //    throw new \Exception('Не загружены модули необходимые для работы модуля');
        //}
    }

    public function templateAction()
    {
        $this->includeComponentTemplate('template');
    }

    /**
     * Подготовка параметров компонента
     * @param $arParams
     * @return mixed
     */
    public function onPrepareComponentParams($arParams)
    {
        // тут пишем логику обработки параметров, дополнение параметрами по умолчанию
        // и прочие нужные вещи
        return $arParams;
    }

    public function callAction()
    {
        $application = Application::getInstance();
        $request     = $application->getContext()->getRequest();
        $action      = $request->get('action');

        if (empty($action)) {
            $action = 'template';
        }

        $this->action = $action;

        $methodActionName = $this->action . 'Action';

        if (!method_exists($this, $methodActionName)) {
            throw new \Exception(sprintf('Action "%s" doesn\'t exists.', $this->action));
        }

        try {
            call_user_func([$this, $methodActionName]);

            global $USER, $APPLICATION;
            if(
                $USER->IsAuthorized()
                && $APPLICATION->GetShowIncludeAreas()
            )
            {
                $arButtons = CIBlock::GetPanelButtons($this->arParams["IBLOCK_ID"], 0, 0, array("SECTION_BUTTONS" => true));
                $this->addIncludeAreaIcons(CIBlock::GetComponentMenu($APPLICATION->GetPublicShowMode(), $arButtons));
            }
        } catch (\Exception $e) {
            print_r($e->getMessage());
        }
    }

    /**
     * Точка входа в компонент
     * Должна содержать только последовательность вызовов вспомогательых ф-ий и минимум логики
     * всю логику стараемся разносить по классам и методам
     */
    public function executeComponent()
    {
        $this->_checkModules();

        try
        {
            if($this->StartResultCache($this->arParams['CACHE_TIME'], '')){
                $this->arResult = [];

                $this->callAction();
            }
        }
        catch (\Bitrix\Main\SystemException $e)
        {
            ShowError($e->getMessage());
        }

    }
}
