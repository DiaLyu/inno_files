<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die(); ?>

<?php
$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addCss(SITE_TEMPLATE_PATH . '/css/main.css');
$asset->addCss(SITE_TEMPLATE_PATH . '/css/courses_main.css');
$asset->addCss(SITE_TEMPLATE_PATH . '/css/course.css');
$asset->addCss(SITE_TEMPLATE_PATH . '/css/simple-lightbox.min.css');

$asset->addJs(SITE_TEMPLATE_PATH . '/js/courses_main.js');
$asset->addJs(SITE_TEMPLATE_PATH . '/js/course.js');
$asset->addJs(SITE_TEMPLATE_PATH . '/js/simple-lightbox.min.js');
?>

<? $courseId = 111; $courseName='Протоколы костной пластики челюстей и регенерации мягких тканей в области дентальных имплантатов' ?>

<div class="mobile-title-image" style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/_tmp/b.png');">
</div>
<div class="course-info-outer separate-block">
    <!--<div class="course-info event-near">-->
    <div class="course-info ">
        <div class="display-622 course-label-outer"><span class="white-label">Курс:</span></div>
        <h1><?php echo($courseName); ?></h1>
        <div class="key-value">
            <div>
                <div>Курс предназначен:</div>
                <div>для хирургов-стоматологов и врачей-стоматологов, получающих сертификат по хирургической стоматологии</div>
            </div>
            <div>
                <div>Формат курса:</div>
                <div>Теория и практика</div>
            </div>
            <div>
                <div>Продолжительность курса:</div>
                <div>1 день</div>
            </div>
        </div>
        <div class="buttons-block">
            <?if($courseId == 174160) {
                ?><a class="rounded-button white-button" href="https://my.mts-link.ru/j/19053205/5888090208" target="_blank" course-id="<? echo($courseId); ?>" course-name="<?php echo($courseName); ?>">Регистрация</a><?
            }else{?>
                <a class="rounded-button white-button course-order-button" course-id="<? echo($courseId); ?>" course-name="<?php echo($courseName); ?>">Забронировать место</a>
            <?}?>
            <a class="rounded-button transparent-button blinked-down-arrow-button smooth-button">Узнать больше о программе</a>
            <script>$(document).on('click', '.smooth-button', function (event) { event.preventDefault(); $('html, body').animate({ scrollTop: $(".smooth-anchor").offset().top - 20 }, 0); });</script>
        </div>
    </div>
    <div class="course-contacts-outer">
        <div class="course-image" style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/_tmp/b.png');"></div>
        <div class="course-contacts">
            <h2>Запись на курс через менеджеров</h2>
            <div class="description">Наши специалисты готовы ответить на все ваши вопросы и помочь с записью на курс. Свяжитесь с нами по указанным номерам телефонов.</div>
            <div class="contacts-block">
                <div class="photos">
                    <div><div style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/_tmp/f1.png');"></div></div>
                    <div><div style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/_tmp/f2.png');"></div></div>
                </div>
                <div class="phones">
                    <div>+7 (925) 293-50-30</div>
                    <div>+7 (925) 575-87-19</div>
                </div>
                <ul class="names">
                    <li>Екатерина</li>
                    <li>Дарья</li>
                </ul>
            </div>
        </div>
    </div>
    <? $APPLICATION->IncludeComponent("inno:eventv3.course-notfound","",Array()); ?>
    <div class="course-details-outer">
        <?php $dates = array(
            array('15-16', 'августа', 'пт', false, true, true),
            array(25, 'октября', 'пт', true, true, false),
            array(13, 'декабря', 'пт', true, true, true),
            array(1, 'января', 'пт', false, true, true),
            array(41, 'февраля', 'пт', false, false, false),
            array(3, 'марта', 'пт', true, true, true),
            array(4, 'марта', 'пт', false, true, true),
            array(25, 'октября', 'пт', true, true, false),
            array(13, 'декабря', 'пт', true, true, true),
            array('15-16', 'августа', 'пт', false, true, true),
            array(25, 'октября', 'пт', true, true, false),
            array(13, 'декабря', 'пт', true, true, true)
        );
        $maxDatesCount = 9;
        $counter = 0;
        $hasHidden = false; ?>

        <?php foreach($dates as $d): ?>
        <?php if($counter == $maxDatesCount) { echo('<div class="hidden-rows">'); $hasHidden = true; } ?>

        <div class="course-details">
            <div class="course-date">
                <div class="course-day"><?php echo($d[0]); ?></div>
                <div class="course-month"><?php echo($d[1]); ?> <span class="disc-symbol"></span><span class="week-day"><?php echo($d[2]); ?></span></div>
            </div>
            <div class="course-location-and-time">
                <div class="course-location">
                    <div class="course-city">Санкт-Петербург</div>
                    <div class="course-address">СПбИНСТОМ,<br class="blinking-line-break" />ул. Невский проспект, 82</div>
                </div>
                <div class="course-time">9:00 - 15:00</div>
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
            <div class="course-amount-and-button">
                <div class="course-amount">20 000 ₽</div>
                <a
                    class="rounded-button green-button course-order-button"
                    course-id="<? echo($courseId); ?>"
                    course-name="<?php echo($courseName); ?>"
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
            $('.show-all-dates-button').click(function() { $('.course-details-outer .hidden-rows').addClass("unhidden-rows"); $(this).remove(); } );
        </script>   

    </div>

</div>


<div class="course-author-outer separate-block">
    <h2 class="course-header">Учись у лучших</h2>
    <div>
        <span class="icon-label icon-label-hat">Кандидат&nbsp;медицинских&nbsp;наук</span>
        <span class="icon-label icon-label-scissors">Опытный&nbsp;хирург</span>
        <span class="icon-label icon-label-cardio">Индивидуальный&nbsp;подход</span>
    </div>

    <div class="course-author-info">
        <div class="course-author-description-outer">            
            <div class="lector-label">лектор</div>
            <h3>Лысенко Анна Валерьевна</h3>
            <div class="course-author-labels">
                <span class="rounded-label blue-label">стаж от 10 лет</span>
                <span class="rounded-label blue-label">хирургия</span>
            </div>   
            <div class="course-author-description">
                <p>Кандидат медицинских наук, доцент кафедры стоматологии общей практики и заведующей курсом хирургической стоматологии.</p>
                <p>Анна Валерьевна опытный стоматолог-хирург и челюстно-лицевой хирург, известный своим мастерством и внимательным подходом к пациентам. Присоединяйтесь к её офлайн курсу и получите уникальные знания и навыки от признанного эксперта.</p>
            </div>
            <a href="/lecturers/lysenko" class="rounded-button green-button book-button"><span>Подробнее</span></a>
        </div>
        <div class="course-author-photo" style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/_tmp/a1.png');">
        </div>
    </div>
</div>


<div class="separate-block course-description-block">
    <h2 class="smooth-anchor course-header">Насыщенная программа курса</h2>
    <div class="course-description-labels separate-sub-block">
        <span class="icon-label icon-label-share">Новейшие&nbsp;методики&nbsp;и&nbsp;технологии</span>
        <span class="icon-label icon-label-instruments">5&nbsp;блоков&nbsp;практических&nbsp;занятий</span>
        <span class="icon-label icon-label-impulse">Обновлённая&nbsp;программа&nbsp;2024&nbsp;года</span>
    </div>

    <div class="course-description-outer separate-sub-block">
        <div class="course-header-label">
            <div><span class="title-label">Начнем с теории<span class="icon icon-book"></span></span></div>
        </div>
        <div class="detailer-slider theory-slider">
            <div class="content-back"></div>


            <div class="detailer-slide">
                <div class="detailer-slide-title">
                    <div class="part-num">часть 1</div>
                    <div class="part-title">Введение и основные концепции</div>
                    <div class="collapse-icon"></div>
                </div>
                <div class="detailer-slide-content">
                    <h3>Введение и основные концепции</h3>
                    <ul>
                        <li>Оценка клинического случая с точки зрения сложности оперативного вмешательства.</li>
                        <li>Анатомические особенности строения верхней и нижней челюсти.</li>
                        <li>Биологические основы костной пластики.</li>
                        <li>Классификация дефектов челюстей.</li>
                        <li>Анализ рентгенологических данных и особенности планирования костно-пластических вмешательств при дефектах костной ткани челюстей.</li>
                    </ul>
                </div>
            </div>


            <div class="detailer-slide">
                <div class="detailer-slide-title">
                    <div class="part-num">часть 2</div>
                    <div class="part-title">Основные виды и принципы костной пластики</div>
                    <div class="collapse-icon"></div>
                </div>
                <div class="detailer-slide-content">
                    <h3>Основные виды и принципы костной пластики</h3>
                    <ul>
                        <li>Основные виды и принципы костной пластики.</li>
                        <li>Виды и характеристики костных материалов.</li>
                        <li>Аутогенная костная ткань – «золотой стандарт» костной пластики.</li>
                        <li>Внутриротовые и внеротовые источники костной ткани.</li>
                        <li>Способы забора аутогенного костного материала в амбулаторных условиях.</li>
                    </ul>
                </div>
            </div>


            <div class="detailer-slide">
                <div class="detailer-slide-title">
                    <div class="part-num">часть 3</div>
                    <div class="part-title">Дефекты мягких тканей и методы их устранения</div>
                    <div class="collapse-icon"></div>
                </div>
                <div class="detailer-slide-content">
                    <h3>Дефекты мягких тканей и методы их устранения</h3>
                    <ul>
                        <li>Дефекты мягких тканей. Классификация и способы их устранения.</li>
                        <li>Сопоставление видов дефектов костной и мягкой тканей челюстей и методик их устранения.</li>
                        <li>Этапы планирования, оперативного вмешательства и послеоперационного ведения пациентов.</li>
                        <li>Вертикальная и горизонтальная аугментация в различных отделах нижней и верхней челюсти.</li>
                    </ul>
                </div>
            </div>

        </div>

        <script>        
            $( document ).ready(function() {
                const theorySlider = new DetailerSlider('.theory-slider');
            });
        </script>

    </div>


    <div class="courses-banner-outer separate-sub-block">

        <div class="courses-banner" style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/course_banner.png');">
            <div class="courses-banner-content">
                <h3>Учитесь больше — платите меньше!</h3>
                <div>скидка до 50% при записи на 2 и более курсов</div>
            </div>
            <div class="courses-banner-timer">
                <div>до конца акции</div>
                <span class="banner-timer"></span>
                <script>      
                    $( document ).ready(function() {
                        const bannerTimer = new BackOrderTimer('.banner-timer', 286200);
                    });
                </script>   
            </div>
        </div>
        
        <div class="courses-banner courses-mobile-banner" style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/course_mobile_banner.png');">
            <div class="courses-banner-content">
                <div><span class="rounded-low-label red-label">Скидки до 50%</span></div>
                <div>при записи на и более курсов</div>
            </div>
        </div>

    </div>


    <div class="course-practical-outer separate-sub-block">
        <div class="course-header-label">
            <div><span class="title-label">Перейдем к практике<span class="icon icon-scissors-2"></span></span></div>
        </div>
        <div class="detailer-slider practical-slider">
            <div class="content-back"></div>


            <div class="detailer-slide">
                <div class="detailer-slide-title">
                    <div class="part-num">часть 1</div>
                    <div class="part-title">Планирование и забор костного материала</div>
                    <div class="collapse-icon"></div>
                </div>
                <div class="detailer-slide-content tooth-slide tooth-slide-1">
                    <h3>Планирование и забор костного материала</h3>
                    <ul>
                        <li>Планирование синус-лифтинга, основываясь на анализе данных конусно-лучевой компьютерной томографии (каждому слушателю предоставляется КЛКТ пациента для отработки навыков планирования).</li>
                        <li>Отработка техники забора костного аутотрансплантата из ветви нижней челюсти с помощью пьезо-аппарата на биологическом фантоме: в виде костных блоков и в виде костной стружки с помощью пьезо-аппаратов.</li>
                        <li>Планирование синус-лифтинга, основываясь на анализе данных конусно-лучевой компьютерной томографии (каждому слушателю предоставляется КЛКТ пациента для отработки навыков планирования).</li>
                        <li>Отработка техники забора костного аутотрансплантата из ветви нижней челюсти с помощью пьезо-аппарата на биологическом фантоме: в виде костных блоков и в виде костной стружки с помощью пьезо-аппаратов.</li>
                    </ul>
                </div>
            </div>


            <div class="detailer-slide">
                <div class="detailer-slide-title">
                    <div class="part-num">часть 2</div>
                    <div class="part-title">Увеличение альвеолярного отростка</div>
                    <div class="collapse-icon"></div>
                </div>
                <div class="detailer-slide-content tooth-slide tooth-slide-2">
                    <h3>Увеличение альвеолярного отростка</h3>
                    <ul>
                        <li>Отработка методик увеличения ширины альвеолярного отростка на биологическом фантоме: по технологии «The Sausage Technique».</li>
                        <li>Отработка методик увеличения высоты альвеолярного отростка на биологическом фантоме: «пластика по Кюри».</li>
                    </ul>
                </div>
            </div>


            <div class="detailer-slide">
                <div class="detailer-slide-title">
                    <div class="part-num">часть 3</div>
                    <div class="part-title">Устранение дефектов</div>
                    <div class="collapse-icon"></div>
                </div>
                <div class="detailer-slide-content tooth-slide tooth-slide-3">
                    <h3>Устранение дефектов</h3>
                    <ul>
                        <li>Отработка техник устранения перфорации слизистой оболочки верхнечелюстной пазухи на биологической модели.</li>
                        <li>Устранение локальных периимплантационных дефектов – направленная костная регенерация. Обучение навыкам применения костного материала, изолирующей мембраны и навыкам фиксации изолирующей мембраны пинами.</li>
                        <li>Возмещение обширных дефектов челюстей для последующей дентальной имплантации.</li>
                    </ul>
                </div>
            </div>


            <div class="detailer-slide">
                <div class="detailer-slide-title">
                    <div class="part-num">часть 4</div>
                    <div class="part-title">Забор мягкотканных трансплантатов</div>
                    <div class="collapse-icon"></div>
                </div>
                <div class="detailer-slide-content tooth-slide tooth-slide-4">
                    <h3>Забор мягкотканных трансплантатов</h3>
                    <ul>
                        <li>Простые и атравматичные способы забора свободного соединительнотканного трансплантата. Практика на биологическом фантоме.</li>
                        <li>Забор свободного десневого трансплантата. Практика на биологическом фантоме.</li>
                        <li>Увеличение ширины кератинизированной десны. Практика на биологическом фантоме.</li>
                    </ul>
                </div>
            </div>


            <div class="detailer-slide">
                <div class="detailer-slide-title">
                    <div class="part-num">часть 5</div>
                    <div class="part-title">Увеличение объема мягких тканей</div>
                    <div class="collapse-icon"></div>
                </div>
                <div class="detailer-slide-content tooth-slide tooth-slide-5">
                    <h3>Увеличение объема мягких тканей</h3>
                    <ul>
                        <li>Апикальное смещение лоскута, забор свободного десневого трансплантата, пластика с использованием свободного десневого трансплантата.</li>
                        <li>Увеличение объема мягких тканей в области имплантатов. Практика на биологическом фантоме: подготовка расщепленного лоскута, забор соединительнотканного трансплантата, пластика с использованием соединительнотканного трансплантата.</li>
                    </ul>
                </div>
            </div>


            <div class="detailer-slide">
                <div class="detailer-slide-title">
                    <div class="part-num">часть 5</div>
                    <div class="part-title">Увеличение объема мягких тканей</div>
                    <div class="collapse-icon"></div>
                </div>
                <div class="detailer-slide-content tooth-slide tooth-slide-4">
                    <h3>Увеличение объема мягких тканей</h3>
                    <ul>
                        <li>Апикальное смещение лоскута, забор свободного десневого трансплантата, пластика с использованием свободного десневого трансплантата.</li>
                        <li>Увеличение объема мягких тканей в области имплантатов. Практика на биологическом фантоме: подготовка расщепленного лоскута, забор соединительнотканного трансплантата, пластика с использованием соединительнотканного трансплантата.</li>
                    </ul>
                </div>
            </div>


            <div class="detailer-slide">
                <div class="detailer-slide-title">
                    <div class="part-num">часть 5</div>
                    <div class="part-title">Увеличение объема мягких тканей</div>
                    <div class="collapse-icon"></div>
                </div>
                <div class="detailer-slide-content tooth-slide tooth-slide-3">
                    <h3>Увеличение объема мягких тканей</h3>
                    <ul>
                        <li>Апикальное смещение лоскута, забор свободного десневого трансплантата, пластика с использованием свободного десневого трансплантата.</li>
                        <li>Увеличение объема мягких тканей в области имплантатов. Практика на биологическом фантоме: подготовка расщепленного лоскута, забор соединительнотканного трансплантата, пластика с использованием соединительнотканного трансплантата.</li>
                    </ul>
                </div>
            </div>


            <div class="detailer-slide">
                <div class="detailer-slide-title">
                    <div class="part-num">часть 5</div>
                    <div class="part-title">Увеличение объема мягких тканей</div>
                    <div class="collapse-icon"></div>
                </div>
                <div class="detailer-slide-content tooth-slide tooth-slide-2">
                    <h3>Увеличение объема мягких тканей</h3>
                    <ul>
                        <li>Апикальное смещение лоскута, забор свободного десневого трансплантата, пластика с использованием свободного десневого трансплантата.</li>
                        <li>Увеличение объема мягких тканей в области имплантатов. Практика на биологическом фантоме: подготовка расщепленного лоскута, забор соединительнотканного трансплантата, пластика с использованием соединительнотканного трансплантата.</li>
                    </ul>
                </div>
            </div>

        </div>

        <script>        
            $( document ).ready(function() {
                const theorySlider = new DetailerSlider('.practical-slider');
            });
        </script>

    </div>


    <div class="courses-device-outer">
        <div class="course-header-label">
            <div><span class="title-label">Оборудование для прохождения курса</span></div>
        </div>
        <div class="courses-device">
            <div class="course-device-title">
                <div class="course-device-text">Для удобства работы слушателям рекомендуется иметь с собой ноутбук, на который можно загрузить КЛКТ.</div>
                <div class="course-device-image">
                </div>
            </div>
            <div class="course-device-description">
                <div class="course-device-description-title">Каждому участнику будут предоставлены все необходимые инструменты для практической работы:</div>
                <ul>
                    <li>Наборы для костной пластики</li>
                    <li>Пьезо-аппарат с насадками для проведения забора костной ткани</li>
                    <li>Инструменты для фиксации костных блоков фирмы Conmet (отвертки, сверла, мини-шурупы, титановые мини-пластины) </li>
                    <li>Наборы для работы с мембранами: пины, пинодержатель</li>
                    <li>Наборы для расщепления альвеолярного отростка</li>
                    <li>Микрохирургические инструменты для работы с мягкими тканями</li>
                    <li>Наборы следующих имплантологических фирм: Inno и Xive.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="separate-block"> 
    <div class="certificate-block">
        <div class="certificate-image"><img src="<?=SITE_TEMPLATE_PATH?>/images/certificate-small.png" /></div>
        <div class="certificate-description">
            <h3>Сертификат подтвердит вашу квалификацию</h3>
            <div class="certificate-text">После завершения курса каждому участнику выдаётся сертификат, подтверждающий квалификацию и навыки. Этот документ поможет в карьерном росте и повысит доверие пациентов.</div>
            <div class="certificate-button">
                <a class="half-rounded-button white-button certificate-button course-order-button" course-id="<? echo($courseId); ?>" course-name="<?php echo($courseName); ?>">Пройти курс и получить сертификат</a>
            </div>
        </div>
    </div>
</div>

<div class="separate-block">
    <div class="gallery-header photo-gallery-header"><h2 class="course-header"></h2><span class="paging-buttons"></span></div>
    <div class="photo-gallery">
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p1.jpg?i=1'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p1.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p2.jpg?i=2'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p2.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p3.jpg?i=3'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p3.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p4.jpg?i=4'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p4.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p5.jpg?i=5'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p5.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p6.jpg?i=6'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p6.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p1.jpg?i=7'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p1.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p2.jpg?i=8'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p2.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p3.jpg?i=9'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p3.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p4.jpg?i=10'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p4.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p5.jpg?i=11'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p5.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p6.jpg?i=12'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p6.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p1.jpg?i=13'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p1.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p2.jpg?i=14'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p2.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p3.jpg?i=15'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p3.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p4.jpg?i=16'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p4.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p5.jpg?i=17'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p5.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p6.jpg?i=18'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p6.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p1.jpg?i=19'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p1.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p2.jpg?i=20'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p2.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p3.jpg?i=21'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p3.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p4.jpg?i=22'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p4.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p5.jpg?i=23'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p5.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p6.jpg?i=24'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p6.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p1.jpg?i=25'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p1.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p2.jpg?i=26'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p2.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p3.jpg?i=27'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p3.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p4.jpg?i=28'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p4.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p5.jpg?i=29'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p5.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p6.jpg?i=30'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p6.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p1.jpg?i=31'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p1.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p2.jpg?i=32'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p2.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p3.jpg?i=33'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p3.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p4.jpg?i=34'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p4.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p5.jpg?i=35'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p5.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p6.jpg?i=36'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p6.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p1.jpg?i=37'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p1.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p2.jpg?i=38'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p2.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p3.jpg?i=39'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p3.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p4.jpg?i=40'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p4.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p5.jpg?i=41'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p5.jpg" /></a>
        <a class="gallery-item" href='<?=SITE_TEMPLATE_PATH?>/images/_tmp/thumb/p6.jpg?i=42'><img src="<?=SITE_TEMPLATE_PATH?>/images/_tmp/p6.jpg" /></a>
    </div>
<script>      
    $( document ).ready(function() {
        const photoGallery = new ContinuousGallery('.photo-gallery', '.photo-gallery-header .paging-buttons');
        var t = new SimpleLightbox('.photo-gallery a');
    });
</script>
</div>

<div class="separate-block">
    <? $APPLICATION->IncludeComponent("inno:eventv3.reviews","",Array()); ?>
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