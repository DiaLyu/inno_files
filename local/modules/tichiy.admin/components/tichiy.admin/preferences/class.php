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

        $APPLICATION->SetTitle('Настройки');

        //\Tichiy\Admin\Helpers\Option::getValue('cat--show-left-menu')

        $options = [
            [
                'NAME' => 'Глобальные опции',
                'CLASS' => 'main',
                'ITEMS' => [
                    [
                        'TYPE' => 'file',
                        'CODE' => 'logo',
                        'NAME' => 'Логотип',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'file',
                        'CODE' => 'logo--big',
                        'NAME' => 'Логотип большой',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'text',
                        'CODE' => 'site--name',
                        'NAME' => 'Название сайта',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'text',
                        'CODE' => 'site--adress',
                        'NAME' => 'Адрес сайта',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'text',
                        'CODE' => 'site--street',
                        'NAME' => 'Улица',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'text',
                        'CODE' => 'site--city',
                        'NAME' => 'Город',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'text',
                        'CODE' => 'site--oblast',
                        'NAME' => 'Область',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'text',
                        'CODE' => 'site--postal',
                        'NAME' => 'Почтовый код',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'text',
                        'CODE' => 'site--phone',
                        'NAME' => 'Телефон',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'text',
                        'CODE' => 'site--email',
                        'NAME' => 'Email',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'textarea',
                        'CODE' => 'site--work-hours',
                        'NAME' => 'Часы работы',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'text',
                        'CODE' => 'vk',
                        'NAME' => 'Ссылка Vk',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'text',
                        'CODE' => 'tg',
                        'NAME' => 'Ссылка Tg',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'text',
                        'CODE' => 'you',
                        'NAME' => 'Ссылка Youtube',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'textarea',
                        'CODE' => 'site--map',
                        'NAME' => 'Ссылка на конструктор карты',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'file',
                        'CODE' => 'no',
                        'NAME' => 'Нет изображения',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'file',
                        'CODE' => 'loader',
                        'NAME' => 'Лоадер',
                        'HINT' => ''
                    ],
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
