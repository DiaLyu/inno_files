<?php

use Bitrix\Main\Routing\RoutingConfigurator;
use Inno\Main\Controllers\BasketController;
use Inno\Main\Controllers\CourseOrderController;
use Inno\Main\Controllers\EducationV4Controller;
use Inno\Main\Controllers\OrderController;
use Inno\Main\Controllers\SetupController;
use Inno\Main\Controllers\UserController;

return function (RoutingConfigurator $routes) {
    $routes->get('/api/basket/get/', [BasketController::class, 'get']);
    $routes->post('/api/basket/delete/', [BasketController::class, 'delete']);
    $routes->post('/api/basket/change/', [BasketController::class, 'change']);
    $routes->get('/api/basket/get-recommended/', [BasketController::class, 'getRecommendedProducts']);

    $routes->post('/api/user/address/add/', [OrderController::class, 'addAddressUser']);
    $routes->post('/api/user/address/edit/', [OrderController::class, 'editAddressUser']);
    $routes->post('/api/user/address/delete/', [OrderController::class, 'deleteAddressUser']);
    $routes->get('/api/user/address/get/', [OrderController::class, 'getAddressesUser']);
    $routes->post('/api/user/address/used/', [OrderController::class, 'setUsedAddressesUser']);
    $routes->get('/api/user/inn/get/', [OrderController::class, 'getInnUser']);

    $routes->get('/api/order/init/{addressId}', [OrderController::class, 'initOrderForm'])->default('addressId', '');
    $routes->get('/api/order/subinit/', [OrderController::class, 'initOrderFormDelivery']);
    $routes->post('/api/order/save/', [OrderController::class, 'saveOrder']);
    $routes->post('/api/address/', [OrderController::class, 'saveOrder']);

    $routes->get('/setup/education/start/', [SetupController::class, 'startEducation']);
    $routes->post('/api/educationV4/modalQuestions/', [EducationV4Controller::class, 'modalQuestions']);
    $routes->post('/api/educationV4/courseOrder/', [EducationV4Controller::class, 'courseOrder']);

    $routes->post('/api/user/delete/', [UserController::class, 'delete']);

    $routes->post('/api/courseOrder/buy/', [CourseOrderController::class, 'buy']);
};