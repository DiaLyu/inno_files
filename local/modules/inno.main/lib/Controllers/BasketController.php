<?php

namespace Inno\Main\Controllers;

use Bitrix\Main\ArgumentException;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\ArgumentOutOfRangeException;
use Bitrix\Main\ArgumentTypeException;
use Bitrix\Main\Engine\ActionFilter\Authentication;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Error;
use Bitrix\Main\InvalidOperationException;
use Bitrix\Main\NotImplementedException;
use Bitrix\Main\ObjectNotFoundException;
use Bitrix\Main\ObjectPropertyException;
use Bitrix\Main\Request;
use Bitrix\Main\SystemException;
use Bitrix\Main\Web\Json;
use Bitrix\Sale;
use Inno\Main\Managers\Basket\Basket;
use Inno\Main\Managers\Product\Product;

class BasketController extends Controller
{
    public function __construct(Request $request = null)
    {
        /** Костыль! Без этого иногда в экшенах недоступен $this->request */
        parent::__construct($request);
    }

    public function configureActions(): array
    {
        return [
            'get' => [
                'prefilters' => [
                    new Authentication()
                ]
            ],
            'delete' => [
                'prefilters' => [
                ],
            ],
            'change' => [
                'prefilters' => [
                ],
            ],
            'getRecommendedProducts' => [
                'prefilters' => [
                ]
            ]
        ];
    }

    /**
     * @throws ArgumentTypeException
     * @throws ArgumentException
     * @throws ObjectPropertyException
     * @throws SystemException
     * @throws NotImplementedException
     */
    public function getRecommendedProductsAction()
    {
        $productManager = new Product();
        return $productManager->getRecommendedProductDTOListByCurrentBasket();
    }

    /**
     * @throws SystemException
     */
    public function getAction()
    {
        $basketManager = new Basket();
        try {
            $basketDTO = $basketManager->getDTOByCurrentUser();

            $allCountItems = 0;
            foreach($basketDTO->items as $item){
                $allCountItems += $item->checked ? $item->quantity : 0;
            }

            $basketDTO = json_decode(json_encode($basketDTO), 1);
            $basketDTO['itemsCount'] = $allCountItems;

            return ['basket' => $basketDTO];
        } catch (ArgumentTypeException|NotImplementedException|InvalidOperationException|ArgumentException $e) {
            $this->addError(new Error($e->getMessage()));
            return null;
        }

    }

    /**
     * @throws ArgumentNullException
     * @throws ArgumentTypeException
     * @throws ArgumentException
     * @throws NotImplementedException
     * @throws ObjectNotFoundException
     * @throws InvalidOperationException
     * @throws SystemException
     */
    public function deleteAction()
    {
        $deleteList = json_decode(file_get_contents('php://input'), true);
        if (count($deleteList['delete']) == 0) {
            $this->addError(new Error('Не указаны товары для удаления'));
            return null;
        }

        $basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), 's1');

        foreach ($deleteList['delete'] as $item) {
            $basketItem = $basket->getItemById($item);
            if (!is_null($basketItem)) {
                $deleteResult = $basketItem->delete();
                if (!$deleteResult->isSuccess()) {
                    foreach ($deleteResult->getErrorMessages() as $errorMessage) {
                        $this->addError(new Error($errorMessage));
                    }
                }
            } else {
                $this->addError(new Error('Товар ' . $item . ' не найден'));
            }
        }

        $basketSaveResult = $basket->save();

        if (!$basketSaveResult->isSuccess()) {
            foreach ($basketSaveResult->getErrorMessages() as $errorMessage) {
                $this->addError(new Error($errorMessage));
            }
        }

        $basketManager = new Basket();
        $basketDTO = $basketManager->getDTOByCurrentUser();
        return ['basket' => $basketDTO];
    }

    /**
     * @throws ArgumentNullException
     * @throws ArgumentTypeException
     * @throws ArgumentOutOfRangeException
     * @throws ArgumentException
     * @throws NotImplementedException
     * @throws InvalidOperationException
     * @throws ObjectNotFoundException
     * @throws SystemException
     */
    public function changeAction()
    {
        $changeList = Json::decode((file_get_contents('php://input')));
        if (count($changeList['change']) == 0) {
            $this->addError(new Error('Не указаны товары'));
            return null;
        }

        $coursesIblock = \Bitrix\Iblock\IblockTable::getList([
            'filter' => [
                '=CODE' => 'courses',
            ],
            'select' => ['ID'],
        ])->fetch();

        $coursesIblockId = (int)$coursesIblock['ID'];

        $basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), 's1');

        foreach ($changeList['change'] as $item) {
            $basketItem = $basket->getItemById($item['id']);

            if (!is_null($basketItem)) {
                $basketItem->setField('QUANTITY', $item['quantity']);
                if ($item['checked'] === false) {
                    $basketItem->setField('DELAY', 'Y');
                } else {
                    $basketItem->setField('DELAY', 'N');
                }

                $productIblockId = \CIBlockElement::GetIBlockByID(
                    $basketItem->getProductId()
                );

                if ((int)$productIblockId === $coursesIblockId) {
                    $basketItem->setFieldNoDemand(
                        'PRODUCT_PROVIDER_CLASS',
                        ''
                    );
                }

            } else {
                $this->addError(new Error('Товар ' . $item['id'] . ' не найден'));
            }
        }

        $basketSaveResult = $basket->save();

        if (!$basketSaveResult->isSuccess()) {
            foreach ($basketSaveResult->getErrorMessages() as $errorMessage) {
                $this->addError(new Error($errorMessage));
            }
        }

        $basketManager = new Basket();
        $basketDTO = $basketManager->getDTOByCurrentUser();
        $allCountItems = 0;
        if ($basketDTO->totalCount == 0) {
            $this->addError(new Error('Нет товаров в корзине'));
        } else {
            foreach($basketDTO->items as $item){
                $allCountItems += $item->checked ? $item->quantity : 0;
            }
        }

        $basketDTO = json_decode(json_encode($basketDTO), 1);
        $basketDTO['itemsCount'] = $allCountItems;

        return ['basket' => $basketDTO];
    }
}