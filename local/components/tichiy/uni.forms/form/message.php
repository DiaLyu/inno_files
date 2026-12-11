<?php
/*
$data = json_decode(file_get_contents('php://input'), true);

require_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php');

if($data['id']){
    $id = \Rest\Helper\Clean::cleanInt($data['id']);

    $analogs = \Rest\Iblock\Props::getAssociatedByID($id);
}
*/
?><div class="d--form scroll--y do--message">
    <div class="d--logo"></div>
    <div class="d--title">Уважаемые клиенты и партнеры!</div>
    <div class="d--text">
        <p>Уведомляем вас о том, что заказы с отправкой в этом году в регионы принимаются до 25 декабря (четверг), по Москве и ближайшему Подмосковью - до 29 декабря (понедельник). После этих дат отправки не гарантированы, но мы сделаем все возможное.</p>
        <p>Также напоминаем, в связи с тем, что дни с 31 декабря по 11 января 2026 года объявлены нерабочими днями, наш офис не работает. </p>
        <p>С 12 января мы принимаем заказы в обычном режиме!</p>
        <p>Всех с наступающим Новым годом и хороших праздников!</p>
        <p>С уважением, команда <b>ИННО</b>!</p>
    </div>
</div>