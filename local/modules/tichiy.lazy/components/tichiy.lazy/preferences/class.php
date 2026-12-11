<?php

use Bitrix\Main\Application;
use Bitrix\Main\UI\Filter\Options as FilterOptions;
use Bitrix\Main\Grid\Options as GridOptions;
use Bitrix\Main\UI\PageNavigation;
use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

class PreferencesComponent extends \CBitrixComponent
{
    protected $action = 'template';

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
        } catch (\Exception $e) {
            print_r($e->getMessage());
        }
    }

    public function templateAction()
    {
        global $APPLICATION;

        Loc::loadMessages(__FILE__);

        $APPLICATION->SetTitle(Loc::getMessage('LAZY_TITLE'));

        $options = [
            [
                'NAME' => 'Глобальные опции',
                'CLASS' => 'lazy--main',
                'ITEMS' => [
                    [
                        'TYPE'      => 'checkbox',
                        'CODE'      => 'lazy--enabled',
                        'NAME'      => 'Автоматический Lazy load включен',
                        'HINT'      => '',
                    ],
                    [
                        'TYPE'      => 'checkbox',
                        'CODE'      => 'webp--enabled',
                        'NAME'      => 'Конвертировать в WEBP',
                        'HINT'      => '',
                    ],
                    /*[
                        'TYPE'      => 'text',
                        'CODE'      => 'lazy--stop',
                        'NAME'      => 'Игнорируемый атрибут',
                        'HINT'      => 'Lazy load и конвертация в webp будут отключены, если к элементу будет применен указанный атрибут. Можно указать только один',
                    ],
                    [
                        'TYPE'      => 'file',
                        'CODE'      => 'lazy--loader',
                        'NAME'      => 'SVG изображение для Lazy load',
                        'HINT'      => 'Загрузим свой lazy лоад файл вы замените стандартный. Удалив, включится стандартный',
                    ],
                    [
                        'TYPE'      => 'list',
                        'CODE'      => 'lazy--list-types',
                        'NAME'      => 'Разрешенные типы изображений',
                        'HINT'      => 'Конвертированы будут только выбранные типы изображений',
                        'MULTIPLE'  => 'Y',
                        'VALUES'    => [
                            [
                                'name' => 'jpg',
                                'value' => 'jpg',
                                'selected' => 'Y',
                            ],
                            [
                                'name' => 'png',
                                'value' => 'png',
                                'selected' => 'Y',
                            ],
                            [
                                'name' => 'jpeg',
                                'value' => 'jpeg',
                                'selected' => 'Y',
                            ],
                        ]
                    ],*/
                ]
            ],
        ];

        $this->arResult['OPTIONS'] = $options;

        $this->includeComponentTemplate('template');
    }

    public function executeComponent()
    {
        $this->callAction();
    }
}
