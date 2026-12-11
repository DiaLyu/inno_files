<?php

namespace Tichiy\Admin\Core;

use Bitrix\Main\EventManager;

abstract class AbstractEventHandler
{
    const MODULE_ID = 'tichiy.admin';

    public static abstract function registerEvents(EventManager $eventManager);

    public static abstract function unRegisterEvents(EventManager $eventManager);
}
