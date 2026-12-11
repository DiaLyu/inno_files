<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die(); ?>

<?php
$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addCss(SITE_TEMPLATE_PATH . '/css/course_question_form.css');
$asset->addJs(SITE_TEMPLATE_PATH . '/js/course_question_form.js');
?>

<div class="course-question-form"> 
    <div class="form-image"></div>
    <div class="form-content">
        <div class="form-title">
            <div class="title">Есть вопросы?<br/>Мы поможем!</div>
            <div class="description">Если у вас остались вопросы, или вы хотите уточнить информацию по обучению, заполните форму, и мы с вами свяжемся.</div>
        </div>
        <div class="form form--3">
            <div class="white-wide-input-header">Имя</div>
            <input placeholder="Имя" class="white-wide-input name" />
            <div class="white-wide-input-header">Телефон</div>
            <input placeholder="+7" class="white-wide-input phone" />
            <button class="transition-gradient-hover-button send-button"><span>Отправить</span></button>
            <div class="wrapper-agreement white-wide-input-notice">
                <div class="input-notice-checkbox">
                    <input type="checkbox" class="select-item policy" checked="" style="display: none;">
                    <div class="custom-checkbox checked"></div>
                </div>
                <div class="m-notice">
                    <?require ($_SERVER['DOCUMENT_ROOT'] . '/includes/license_form.php');?>
                </div>
            </div>
        </div>

        <div class="course-question-form-shade">
            <div><img src="/local/templates/inno-2025/images/tick-circle.svg" /></div>
            <div class="title">Спасибо за обращение</div>
            <div>В ближайшее время с Вами свяжется специалист для консультации</div>
        </div>
    </div>
</div>
<div class="course-statistics">
    <div>
        <div class="inc-val" target-value="300">0</div>
        <div>провели курсов</div>
    </div>
    <div>
        <div class="inc-val" target-value="1300">0</div>
        <div>часов практики</div>
    </div>
    <div>
        <div class="inc-val" target-value="3600">0</div>
        <div>довольных участников</div>
    </div>
    <div>
        <div class="inc-val" target-value="4300">0</div>
        <div>сертификатов выдано</div>
    </div>
</div>

<script>
    function Increment(element, value, maxValue, step, timeInterval) {
        const v = FormatNumberWithSeparator(value >= maxValue ? maxValue : Math.round(value), 0) + '+';
        element.html(v);

        if(value < maxValue) {
            setTimeout(() => {
                Increment(element, value + step, maxValue, step, timeInterval);
            }, timeInterval);
        }
    }

    var scrolled = false;
    $(window).scroll(function() {
    var hT = $('.course-statistics').offset().top, 
        hH = $('.course-statistics').outerHeight(),
        wH = $(window).height(),
        wS = $(this).scrollTop();
        if (scrolled !== true && wS > (hT+hH-wH)){
            scrolled = true;
            const els = $('.course-statistics .inc-val');
            const maxIterationsCount = 100;
            for(const el of els) {
                const e = $(el);
                const maxVal = parseInt(e.attr('target-value'));
                Increment(e, 0, maxVal, maxVal / maxIterationsCount, 20);
            }
        }
    });
</script>
