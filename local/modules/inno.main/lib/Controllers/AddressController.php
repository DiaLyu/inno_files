<?php

namespace Inno\Main\Controllers;

use Bitrix\Main\Engine\CurrentUser;
use Inno\Main\Entity\AddressTable;

class AddressController
{
    public function getAddressesFormAction(){
        $response = [];
        $app = \Bitrix\Main\Application::getInstance();

        $addressId = $app->getCurrentRoute()->getParameterValue('addressId');

        $response['address'] = [];
        $response['addressId'] = 0;

        $resultAddressTableGetList = AddressTable::getList(
            [
                'filter' => [
                    'user_id' => CurrentUser::get()->getId(),
                    'is_used' => true,
                    'deleted' => false
                ]
            ]);
        if ($resultAddressTableGetList->getSelectedRowsCount() > 0) {
            $addresses = $resultAddressTableGetList->fetchAll();
        }

        if (! is_null($addresses[0])) {
            $response['address'] = $addresses[0];
            $response['addressId'] = (int) $addresses[0]['id'];
        }

        return $response;
    }
}