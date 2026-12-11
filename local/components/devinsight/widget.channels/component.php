<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
    if ($_SERVER['REQUEST_URI'] !== '/personal/cart/' && $_SERVER['REQUEST_URI'] !== '/personal/cart/order/'){
        $this->IncludeComponentTemplate();
    }
?>