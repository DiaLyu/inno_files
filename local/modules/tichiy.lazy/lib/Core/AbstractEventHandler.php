<?php

namespace Tichiy\Lazy\Core;

use Bitrix\Main\EventManager;

abstract class AbstractEventHandler
{
    const MODULE_ID = 'tichiy.lazy';

    public static abstract function registerEvents(EventManager $eventManager);

    public static abstract function unRegisterEvents(EventManager $eventManager);
}
