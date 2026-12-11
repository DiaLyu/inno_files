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
                        'TYPE' => 'file',
                        'CODE' => 'site--map-image',
                        'NAME' => 'Изображение карты',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'text',
                        'CODE' => 'site--adress-link',
                        'NAME' => 'Ссылка на карту',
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
                        'CODE' => 'site--postal',
                        'NAME' => 'Почтовый код',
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
                        'CODE' => 'site--city',
                        'NAME' => 'Город',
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
                        'CODE' => 'site--dom',
                        'NAME' => 'Дом',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'text',
                        'CODE' => 'site--stroenie',
                        'NAME' => 'Строение',
                        'HINT' => ''
                    ],
                    [
                        'TYPE' => 'text',
                        'CODE' => 'site--ofis',
                        'NAME' => 'Офис',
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
                        'TYPE' => 'text',
                        'CODE' => 'max',
                        'NAME' => 'Ссылка max',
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
            [
                'NAME' => 'Страницы',
                'CODE' => 'pages',
                'CLASS' => 'pages',
                'GROUPS' => [
                    [
                        'NAME' => 'О компании',
                        'CLASS' => 'about',
                        'ITEMS' => [
                            [
                                'TYPE' => 'textarea',
                                'CODE' => 'about-zag',
                                'NAME' => 'Заголовок',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'textarea',
                                'CODE' => 'about--com',
                                'NAME' => 'Название компании',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'textarea',
                                'CODE' => 'about--stat',
                                'NAME' => 'Статус компании',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'textarea',
                                'CODE' => 'about--sub',
                                'NAME' => 'Подзаголовок',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'file',
                                'CODE' => 'about--cowell',
                                'NAME' => 'Cowelmedi Logo',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'textarea',
                                'CODE' => 'about--cowell-t',
                                'NAME' => 'Cowelmedi Текст',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'file',
                                'CODE' => 'about--cowell-s',
                                'NAME' => 'Logo страны Cowelmedi',
                                'HINT' => '',
                                //'EXT' => '.svg',
                            ],
                            [
                                'TYPE' => 'text',
                                'CODE' => 'about--cowell-c',
                                'NAME' => 'Название страны Cowelmedi',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'file',
                                'CODE' => 'about--cowell-right',
                                'NAME' => 'Cowelmedi правое изображение',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'file',
                                'CODE' => 'about--c-a-logo',
                                'NAME' => 'Первая отличительная черта. Иконка',
                                'HINT' => '',
                                'EXT' => '.svg',
                            ],
                            [
                                'TYPE' => 'text',
                                'CODE' => 'about--c-a-title',
                                'NAME' => 'Первая отличительная черта. Заголовок',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'text',
                                'CODE' => 'about--c-a-text',
                                'NAME' => 'Первая отличительная черта. Описание',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'file',
                                'CODE' => 'about--c2-a-logo',
                                'NAME' => 'Вторая отличительная черта. Иконка',
                                'HINT' => '',
                                'EXT' => '.svg',
                            ],
                            [
                                'TYPE' => 'text',
                                'CODE' => 'about--c2-a-title',
                                'NAME' => 'Вторая отличительная черта. Заголовок',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'text',
                                'CODE' => 'about--c2-a-text',
                                'NAME' => 'Вторая отличительная черта. Описание',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'file',
                                'CODE' => 'about--c3-a-logo',
                                'NAME' => 'Третья отличительная черта. Иконка',
                                'HINT' => '',
                                'EXT' => '.svg',
                            ],
                            [
                                'TYPE' => 'text',
                                'CODE' => 'about--c3-a-title',
                                'NAME' => 'Третья отличительная черта. Заголовок',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'text',
                                'CODE' => 'about--c3-a-text',
                                'NAME' => 'Третья отличительная черта. Описание',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'file',
                                'CODE' => 'about--sci-logo',
                                'NAME' => 'Лого Scilogex',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'file',
                                'CODE' => 'about--sci-s',
                                'NAME' => 'Logo страны Scilogex',
                                'HINT' => '',
                                //'EXT' => '.svg',
                            ],
                            [
                                'TYPE' => 'text',
                                'CODE' => 'about--sci-c',
                                'NAME' => 'Название страны Scilogex',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'textarea',
                                'CODE' => 'about--sci-tt',
                                'NAME' => 'Scilogex верхний текст',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'file',
                                'CODE' => 'about--sci-tban',
                                'NAME' => 'Scilogex верхний баннер',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'text',
                                'CODE' => 'about--sci-btitle',
                                'NAME' => 'Scilogex заголовок нижнего текста',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'textarea',
                                'CODE' => 'about--sci-btext',
                                'NAME' => 'Scilogex заголовок нижнего текста',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'file',
                                'CODE' => 'about--sci-bImgDe',
                                'NAME' => 'Scilogex нижний баннер (декстоп)',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'file',
                                'CODE' => 'about--sci-bImgMob',
                                'NAME' => 'Scilogex нижний баннер (адаптив)',
                                'HINT' => ''
                            ],
                        ]
                    ],
                    [
                        'NAME' => 'Баннер спец. предложений на главной',
                        'CLASS' => 'm--spec',
                        'ITEMS' => [
                            [
                                'TYPE' => 'file',
                                'CODE' => 'cpec--banner-d',
                                'NAME' => 'Баннер спецпредложений. Десктоп',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'file',
                                'CODE' => 'cpec--banner-m',
                                'NAME' => 'Баннер спецпредложений. Адаптив',
                                'HINT' => ''
                            ],
                            [
                                'TYPE' => 'text',
                                'CODE' => 'cpec--link',
                                'NAME' => 'Ссылка с баннера',
                                'HINT' => ''
                            ],
                        ]
                    ],
                ],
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
