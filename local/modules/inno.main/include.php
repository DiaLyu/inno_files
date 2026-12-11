<?php

use Bitrix\Main\Loader;

/**
 * Независимо от того подтягивает композер классы модуля или нет, все равно классы модуля необходимо прописать
 * в стандартном загрузчике битрикса, так как некоторые внутренние функции ядра это используют.
 */
try {
    Loader::registerAutoLoadClasses(
        'inno.main',
        [
            '\Inno\Main\Controllers\BasketController' => 'lib/Controllers/BasketController.php',
            '\Inno\Main\Controllers\OrderController' => 'lib/Controllers/OrderController.php',
            '\Inno\Main\Controllers\SetupController' => 'lib/Controllers/SetupController.php',
            '\Inno\Main\Controllers\UserController' => 'lib/Controllers/UserController.php',
            '\Inno\Main\Controllers\EducationV4Controller' => 'lib/Controllers/EducationV4Controller.php',
            '\Inno\Main\DTO\Basket\Basket' => 'lib/DTO/Basket/Basket.php',
            '\Inno\Main\DTO\Basket\Item' => 'lib/DTO/Basket/Item.php',
            '\Inno\Main\DTO\Product\Product' => 'lib/DTO/Product/Product.php',
            '\Inno\Main\DTO\Order\Form' => 'lib/DTO/Order/Form.php',
            '\Inno\Main\Managers\CheckoutDelivery' => 'lib/Managers/CheckoutDelivery.php',
            '\Inno\Main\Managers\Basket\CourseBasketProperties' => 'lib/Managers/Basket/CourseBasketProperties.php',
            '\Inno\Main\Actions\CalcMajorExpressDeliveryBaseWithCowellmediAction' => 'lib/Actions/CalcMajorExpressDeliveryBaseWithCowellmediAction.php',
            '\Inno\Main\Managers\Basket\Basket' => 'lib/Managers/Basket/Basket.php',
            '\Inno\Main\Managers\Product\Product' => 'lib/Managers/Product/Product.php',
            '\Inno\Main\Traits\ErrorableTrait' => 'lib/Traits/ErrorableTrait.php',
            '\Inno\Main\Traits\SingletonTrait' => 'lib/Traits/SingletonTrait.php',
            '\Inno\Main\Factories\Basket\BasketFactory' => 'lib/Factories/Basket/BasketFactory.php',
            '\Inno\Main\Factories\Product\ProductFactory' => 'lib/Factories/Product/ProductFactory.php',
            '\Inno\Main\Factories\Basket\BasketItemFactory' => 'lib/Factories/Basket/BasketItemFactory.php',
            '\Inno\Main\Repository\File' => 'lib/Repository/File.php',
            '\Inno\Main\Repository\Product' => 'lib/Repository/Product.php',
            '\Inno\Main\Entity\AddressTable' => 'lib/Entity/AddressTable.php',
            '\Inno\Main\Resource\Order\BasketResource' => 'lib/Resource/Order/BasketResource.php',
            'Inno\Main\Repository\Course' => 'lib/Repository/Course.php',
            'Inno\Main\Repository\CoursesBanner' => 'lib/Repository/CoursesBanner.php'
        ]
    );
} catch (\Bitrix\Main\LoaderException $e) {
    \Bitrix\Main\Diag\Debug::dumpToFile($e->getMessage());
    \Bitrix\Main\Diag\Debug::dumpToFile($e->getTrace());
}
