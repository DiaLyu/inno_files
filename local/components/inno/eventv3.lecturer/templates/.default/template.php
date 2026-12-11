<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die(); ?>

<?php
$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addCss(SITE_TEMPLATE_PATH . '/css/main.css');
$asset->addCss(SITE_TEMPLATE_PATH . '/css/courses_main.css');
$asset->addCss(SITE_TEMPLATE_PATH . '/css/lector.css');

$asset->addJs(SITE_TEMPLATE_PATH . '/js/courses_main.js');
$asset->addJs(SITE_TEMPLATE_PATH . '/js/lector.js');
?>

<div class="lector-banner">
    <div class="lector-photo" style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/_tmp/a1.png');"></div>
    <div class="lector-info">
        <div>лектор</div>
        <div class="name">Лысенко Анна Валерьевна</div>
        <div class="labels">
            <div class="label hat">Кандидат медицинских наук</div>
            <div class="label cardio">Индивидуальный подход</div>
            <div class="label scissors">Опытный хирург</div>
        </div>
        <div class="key-value-outer">
            <div class="key-value">
                <div>Опыт работы:</div>
                <div>от 10 лет</div>
            </div>
            <div class="key-value">
                <div>Направление:</div>
                <div>доцент кафедры стоматологии общей практики, стоматолог-хирург, челюстно-лицевой хирург</div>
            </div>
            <div class="key-value">
                <div>Образование:</div>
                <div class="experience-stack">
                    <div class="experience">
                        <div>2013</div>
                        <div>Первый Санкт-Петербургский государственный медицинский университет им.акад.И.П.Павлова, диплом с отличием.</div>
                    </div>
                    <div class="experience">
                        <div>2014</div>
                        <div>интернатура по специальности «Стоматология общей практики».</div>
                    </div>
                    <div class="experience">
                        <div>2016</div>
                        <div>клиническая ординатура по специальности «Челюстно-лицевая хирургия».</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<? $APPLICATION->IncludeComponent("inno:eventv3.course-notfound","",Array()); ?>
<div class="lector-dates">
<?php $dates = array(
    array('15-16', 'августа', 'пт', false, true, true, 'Дентальная имплантология. Базовый курс.'),
    array(25, 'октября', 'пт', true, true, false, 'Синус-лифтинг'),
    array(13, 'декабря', 'пт', true, true, true, 'Протоколы костной пластики челюстей и регенерации мягких тканей в области дентальных имплантатов'),
    array(1, 'января', 'пт', false, true, true, 'Дентальная имплантология. Базовый курс.'),
    array(41, 'февраля', 'пт', false, false, false, 'Дентальная имплантология. Базовый курс.'),
    array(3, 'марта', 'пт', true, true, true, 'Дентальная имплантология. Базовый курс.'),
    array(4, 'марта', 'пт', false, true, true, 'Дентальная имплантология. Базовый курс.'),
    array(25, 'октября', 'пт', true, true, false, 'Дентальная имплантология. Базовый курс.'),
    array(13, 'декабря', 'пт', true, true, true, 'Дентальная имплантология. Базовый курс.'),
    array('15-16', 'августа', 'пт', false, true, true, 'Дентальная имплантология. Базовый курс.'),
    array(25, 'октября', 'пт', true, true, false, 'Дентальная имплантология. Базовый курс.'),
    array(13, 'декабря', 'пт', true, true, true, 'Дентальная имплантология. Базовый курс.')
);
$maxDatesCount = 9;
$counter = 0;
$hasHidden = false; ?>
<?php foreach($dates as $d): ?>
<?php if($counter == $maxDatesCount) { echo('<div class="hidden-rows">'); $hasHidden = true; } ?>
    <div class="date-row">
        <div class="date-and-labels">
            <div class="course-date">
                <div class="course-day"><?php echo($d[0]); ?></div>
                <div class="course-month"><?php echo($d[1]); ?> <span class="disc-symbol"></span><span class="week-day"><?php echo($d[2]); ?></span></div>
            </div>
            <div class="course-labels">
                <? if ($d[3]): ?>
                    <span class="rounded-label green-gradient-label tooltip-container innoeducation-label">INNOEDUCATION<span class="tooltip-item tooltip-blue">Краткое описание для понимания пользователя, чем этот курс отличается от других</span></span>
                <? endif; ?>
                <? if ($d[4]): ?>
                    <span class="rounded-label green-label tooltip-container">&nbsp;i&nbsp;<span class="tooltip-item tooltip-gray">Количество мест ограничено<br/>Видеосъемка запрещена</span></span>
                <? endif; ?>
                <? if ($d[5]): ?>
                    <span class="rounded-label red-label tooltip-container">-15%</span>
                <? endif; ?>
            </div>
        </div>
        <div class="title-and-address">
            <div class="course-title"><?php echo($d[6]); ?></div>
            <div class="course-address">
                <div>Санкт-Петербург</div>
                <div class="address">СПбИНСТОМ,<br/>ул. Невский проспект, 82</div>
                <div class="time">9:00 - 15:00</div>
            </div>
        </div>
        <div class="price-and-button">
            <div class="course-price"><?php echo($counter == 0 ? 'от ' : '') ?>20 000 ₽</div>
            <a
                class="rounded-button green-button course-order-button"
                course-id="<? echo($counter); ?>"
                course-name="<?php echo($d[6]); ?>"
                course-date-time="<?php echo($d[0]); ?>-<?php echo($d[1]); ?>-2024"
                course-display-date-time="<?php echo($d[0]); ?> <?php echo($d[1]); ?> 2024 9:00 - 15:00">
                    <span>Записаться</span>
            </a>
        </div>
    </div>
<?php if($counter == count($dates) - 1 && $hasHidden == true) { echo('</div>'); $hasHidden = true; } $counter++; ?>
<?php endforeach; ?>


<?php if(count($dates) > $maxDatesCount) { echo("<a class=\"low-rounded-button transparent-green-button show-more-button show-all-dates-button\">Показать еще</a>"); } ?>
<script>  
    $('.show-all-dates-button').click(function() { $('.lector-dates .hidden-rows').addClass("unhidden-rows"); $(this).css("display", "none"); } );
</script>

</div>

<div class="biografy-outer">
    <div class="biografy">
        <h3>Биография</h3>
        <p>Лысенко Анна Валерьевна в 2016 г. поступила в аспирантуру на кафедру стоматологии хирургической и челюстно-лицевой хирургии ПСПбГМУ имени акад. И.П. Павлова. В 2019 году успешно защитила кандидатскую диссертацию на тему: «Профилактика, диагностика и лечение одонтогенного перфоративного верхнечелюстного синусита».</p>
        <p>В настоящий момент возглавляет отделение хирургической стоматологии клиники стоматологии НИИ Стоматологии и челюстно-лицевой хирургии.</p>
        <p>Ведет активную клиническую работу в амбулаторных и стационарных условиях. Выполняет удаление зубов любой степени сложности, костно-пластические оперативные вмешательства на челюстях для последующей дентальной имплантации, установка дентальных имплантатов, вмешательства на верхнечелюстной пазухе по поводу одонтогенного верхнечелюстного синусита, инородных тел верхнечелюстной пазухи, а так же удаление новообразований челюстно-лицевой области.</p>
        <p>Занимается научной деятельностью, направленной на внедрение IT-технологий в практическую медицину.</p>
    </div>
</div>

<? $APPLICATION->IncludeComponent("inno:eventv3.requetst.form","",Array()); ?>

<div class="pre-footer-buttons">
    <a class="low-rounded-button transparent-green-button" href="/education/">Все курсы</a>
    <a class="low-rounded-button transparent-green-button" href="/lecturers/">Все лекторы</a>
</div>


<script>      
    $( document ).ready(function() {
        const courseOrderWindows = $('.course-order-button').courseOrderWindow();
    });
</script>