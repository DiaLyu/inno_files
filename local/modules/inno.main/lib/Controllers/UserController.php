<?php

namespace Inno\Main\Controllers;

use Bitrix\Main\Engine\ActionFilter\Authentication;
use Bitrix\Main\Engine\ActionFilter\Csrf;
use Bitrix\Main\Engine\ActionFilter\HttpMethod;
use Bitrix\Main\Engine\Controller;
use Bitrix\Main\Error;
use Bitrix\Main\UserTable;

class UserController extends Controller
{
    /*public function __construct(Request $request = null)
    {
        parent::__construct($request);
    }*/

    public function configureActions(): array
    {
        return [
            'delete' => [
                'prefilters' => [
                    new Authentication(),
                    new HttpMethod([HttpMethod::METHOD_POST]),
                    new Csrf(),
                ]
            ]
        ];
    }

    public function deleteAction(int $id)
    {
        if ($id == 1) {
            $this->addError(new Error('Нельзя удалить профиль с id=1! Суперадмин!'));
            return null;
        }

        if ($id > 0) {
            $resultUser = \CUser::GetByID($id);
            if ($resultUser->SelectedRowsCount() > 0) {
                $user = $resultUser->Fetch();
                $newLogin = $user['LOGIN'] . '_!_';
                $newPassword = password_hash($user['LOGIN'] . '_!_supersalt', PASSWORD_BCRYPT);
                $fields = [
                    "LOGIN" => $newLogin,
                    "PASSWORD" => $newPassword,
                    "CONFIRM_PASSWORD" => $newPassword,
                ];

                $user = new \CUser;
                $user->Update($id, $fields);
                if ($user->LAST_ERROR) {
                    $this->addError(new Error($user->LAST_ERROR));
                    return null;
                } else {
                    global $USER;
                    $USER->Logout();
                    return [
                        'message' => 'Профиль удален'
                    ];
                }

            } else {
                $this->addError(new Error('Пользователь не найден'));
                return null;
            }
        }

        $this->addError(new Error('Профиль не удален'));
        return null;
    }
}
