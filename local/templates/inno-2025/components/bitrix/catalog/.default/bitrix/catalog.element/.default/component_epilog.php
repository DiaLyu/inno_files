<?php
use Bitrix\Catalog\SubscribeTable;
use Bitrix\Catalog\Product\SubscribeManager;

global $USER;
$userId = $USER->GetID();
$subsctibed = $subID = [];

if ($userId > 0){
    foreach ($arResult['LIST'] as $k => $item) {
        $filter = array(
            'ITEM_ID' => $item['ID'],
            '=SITE_ID' => SITE_ID,
            /*array(
                'LOGIC' => 'OR',
                array('=DATE_TO' => false),
                array('>DATE_TO' => date($DB->dateFormatToPHP(\CLang::getDateFormat('FULL')), time()))
            )*/
        );

        if ($userId > 0)
            $filter['USER_ID'] = $userId;
        else{
            if (!empty($_SESSION['SUBSCRIBE_PRODUCT']['TOKEN']) && !empty($_SESSION['SUBSCRIBE_PRODUCT']['USER_CONTACT'])){
                $filter['=Bitrix\Catalog\SubscribeAccessTable:SUBSCRIBE.TOKEN'] = $_SESSION['SUBSCRIBE_PRODUCT']['TOKEN'];
                $filter['=Bitrix\Catalog\SubscribeAccessTable:SUBSCRIBE.USER_CONTACT'] = $_SESSION['SUBSCRIBE_PRODUCT']['USER_CONTACT'];
            }else{
                $item['IS_SUBSCRIBED'] = false;
            }
        }

        $queryObject = SubscribeTable::getList(array('select' => array('*'), 'filter' => $filter));
        $subscribeManager = new SubscribeManager;
        $listRealItemId = [];

        while ($subscribe = $queryObject->fetch()) {
            $id = $subscribe['ITEM_ID'];

            $subscribeManager->setSessionOfSibscribedProducts($id);
            $listRealItemId[] = $id;
            $subID[$id] = $subscribe['ID'];
        }

        if (in_array($item['ID'], $listRealItemId)){
            $item['IS_SUBSCRIBED'] = true;
            $subsctibed[] = $item['ID'];
        }else{
            $item['IS_SUBSCRIBED'] = false;
        }
    }

    if(!empty($subsctibed)){
        ?><script>
            let sub = [<?=implode(',',$subsctibed)?>];
            let subscribed = <?=CUtil::PHPToJSObject($subID); // передаем массив в JS?>;

            for (let i = 0; i < sub.length; i++){
                var el = document.querySelectorAll('.js--product[data-parentid="' + sub[i] + '"]')
                for (let j = 0; j < el.length; j++){
                    if(!!el[j]){
                        el[j].classList.add('--subscribed')
                        if(!!subscribed[sub[i]]){
                            el[j].setAttribute('data-sub', subscribed[sub[i]])
                        }
                    }else {
                        el.classList.remove('--subscribed')
                    }
                }
            }
        </script><?php
    }
}