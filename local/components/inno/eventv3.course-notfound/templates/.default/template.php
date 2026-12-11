<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die(); ?>
 
<?php
$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addCss($componentPath . '/course-notfound.css');
$asset->addJs($componentPath . '/course-notfound.js');
?>

<div class="no-data-form">
    <div>
        <h3>Все даты для записи заняты</h3>
        <div>Вы можете оставить свой номер телефона, и мы свяжемся с вами, когда откроется регистрация </div>
    </div>    
    <div class="form">
        <div class="white-wide-input-header">Имя</div>
        <input placeholder="Имя" class="white-wide-input name" />
        <div class="white-wide-input-header">Телефон</div>
        <input placeholder="+7" class="white-wide-input phone" />
        <button class="transition-gradient-hover-button send-button exclude-gradient-mobile"><span>Записаться в лист ожидания</span></button>
        <div class="white-wide-input-notice">Нажимая на кнопку «Записаться в лист ожидания», вы подтверждаете свое согласие на обработку персональных данных</div>
    </div>
    <div class="success">
        <div></div>
        <div>
            <div class="green-ok"></div>
            <div class="title">Вы записаны в лист ожидания</div>
            <div>Спасибо, что проявили интерес! Мы уведомим вас, как только появится возможность зарегистрироваться на курс</div>
        </div>
    </div>
</div>