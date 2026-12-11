<?php

use Bitrix\Main\Routing\Controllers\PublicPageController;
use Bitrix\Main\Routing\RoutingConfigurator;

return function (RoutingConfigurator $routes) {
    $routes->get('/lecturers-main/{CODE}/', new PublicPageController(('/lecturers-main/lecturer.php')));
    $routes->get('/education-main/{CODE}/', new PublicPageController(('/education-main/course.php')));
};