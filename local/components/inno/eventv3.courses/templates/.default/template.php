<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * @global CMain $APPLICATION
 * @var array $arResult
 */
?>

<?php
$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addCss('/local/templates/inno-2025/css/main.css');
$asset->addCss('/local/templates/inno-2025/css/courses_main.css');
$asset->addCss('/local/templates/inno-2025/css/courses.css');

$asset->addJs('/local/templates/inno-2025/js/main.js');
$asset->addJs('/local/templates/inno-2025/js/courses_main.js');
$asset->addJs('/local/templates/inno-2025/js/courses.js');

?>
<div class="separate-block top-banner">
    <div class="left-banner">
        <?= $arResult['BANNERS']['LEFT']['DESCRIPTION']; ?>
    </div>

    <div class="right-banner">
        <!-- ! Slider main container -->
        <div class="swiper">
            <div class="swiper-wrapper">
                <?php foreach ($arResult['BANNERS']['RIGHT'] as $slide): ?>
                    <div class="swiper-slide">
                        <div class="back-image" style="background-image: url('<?= $slide['BANNER_DESKTOP'] ?>')"
                             alt="<?= $slide['NAME'] ?>"></div>
                        <div class="content">
                            <div class="text">
                                <?if($slide['IS_PLACE'] == 'Y'){?>
                                    <div class="course--place">Необходимо уточнить наличие мест</div>
                                <?}else{
                                    ?><p>Идет набор</p><?
                                }?>
                                <h2><?=$slide['NAME']?></h2>
                                <div class="main-info">
                                    <?if($slide['DATE']){?>
                                        <div class="info info-date"><div>дата</div><div><?=$slide['DATE']?></div></div>
                                    <?}?>
                                    <?if($slide['FROM'] && $slide['TO']){?>
                                        <div class="info info-time"><div>время</div><div>с <?=$slide['FROM']?> до <?=$slide['TO']?></div></div>
                                    <?}?>
                                    <?if($slide['LOCATION']){?>
                                        <div class="info info-city"><div>город</div><div><?=$slide['LOCATION']?></div></div>
                                    <?}?>
                                    <?if($slide['PRICE'] || $slide['ACTUAL_PRICE'] || $slide['ACTUAL_PRICE'] == 0){?>
                                        <?if ($slide['ACTUAL_PRICE']) { ?>
                                            <div class="info info-price"><div>цена</div><div><?=$slide['ACTUAL_PRICE'] ?></div></div>
                                        <? } else { ?>
                                            <div class="info info-price"><div>цена</div><div><?=(int)$slide['PRICE'] > 0 ? $slide['PRICE'] : 'бесплатно'?></div></div>
                                        <? } ?>
                                    <?}?>
                                </div>
                            </div>
                            <?if($slide['BANNER_LINK']){?>
                                <a class="half-rounded-button transparent-white-button" href="<?= $slide['BANNER_LINK']; ?>"><?= $slide['BANNER_EDU_BTN_NAME'] ?: 'Подробная программа'; ?></a>
                            <?}?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <!-- If we need pagination -->
            <div class="swiper-pagination"></div>

        </div>
    </div>

    <script>
        $(function () {
            window.swiper = new Swiper('.right-banner .swiper', {
                // Optional parameters
                direction: 'horizontal',
                loop: true,

                // If we need pagination
                pagination: {
                    el: '.right-banner .swiper-pagination',
                    clickable: true
                },
                autoplay: {
                    delay: 10000,
                }

            });
        });
    </script>
</div>

<div class="calendar-header gallery-header-with-additional-text">
    <h2 class="course-header">Выберите курс</h2>
    <span class="text">Для вашего удобства мы создали календарь с датами курсов.<br/> Фильтры ниже помогут вам выбрать курс по интересующим вас параметрам.</span>
    <span class="paging-buttons"></span>
</div>
<div class="calendar-outer"></div>

<div class="filters-panel">
    <div class="clear-filters-outer hidden">
        <div class="clear-filters"></div>
    </div>
    <div class="date-filter-label-outer hidden">
        <div class="date-filter-label"><span class="date"></span><span class="cross-icon"></span></div>
    </div>
    <ul class="course-filter" name="courses" header="курс" mobile-header="Выберите курс" min-item-height="64">
    </ul>

    <ul class="course-filter" name="cities" header="город" mobile-header="Выберите город" min-item-height="33"
        align-items="center">
    </ul>

    <ul class="course-filter" name="lectors" header="лектор" mobile-header="Выберите лектора" min-item-height="48"
        align-items="center">
    </ul>
<?/*?>
    <div class="innoeducation-label course--label">
        <div class="active-background"></div>
        <div class="basic">INNOEDUCATION</div>
        <span class="cross-icon"></span>
        <div class="txt">обучение</div>
    </div>
<?*/?>
    <div class="innobasic-label course--label">
        <div class="active-background"></div>
        <div class="basic">INNOBASIC<span class="cross-icon"></span></div>
        <div class="txt">базовый уровень</div>
    </div>

    <div class="innopro-label course--label">
        <div class="active-background"></div>
        <div class="basic">INNOPRO<span class="cross-icon"></span></div>
        <div class="txt">для продвинутых</div>
    </div>

    <div class="innoonline-label course--label">
        <div class="active-background"></div>
        <div class="basic">INNO ONLINE<span class="cross-icon"></span></div>
        <div class="txt">онлайн формат</div>
    </div>
</div>

<script>

    //TODO: remove
    const testItems = <?=$arResult['CARDS_JSON']?>;
    const coursesByMonth = {};
    for (const day of testItems) {
        if (!coursesByMonth[day.date.month]) {
            coursesByMonth[day.date.month] = [];
        }

        let found = false;
        for (let dd of coursesByMonth[day.date.month]) {
            if (dd.day === day.date.day) {
                dd.count++;
                found = true;
                break;
            }
        }

        if (found !== true) {
            coursesByMonth[day.date.month].push({day: day.date.day, count: 1});
        }
    }

    //TODO: end remove


    function ScrollToFilters() {
        $('html, body').animate({scrollTop: $(".filters-panel").offset().top - 20}, 0);
    }

    $(document).ready(function () {

        const comboBoxes = $('.filters-panel .course-filter').multiComboBox({
            onSelect: function (name, items) {
                filters[name] = items;
                ApplyFilter();
            }
        });
        let comboBoxDict = {};
        for (const cb of comboBoxes) {
            comboBoxDict[cb.GetName()] = cb;
        }


        const filterGrid = $('.courses-results').coursesFilterGrid({
            alwaysVisibleCount: 9,
            onDataLoaded: function (items) {
                let courseNames = [];
                let cities = [];
                let lectors = [];
                if (items && items.length > 0) {
                    for (const item of items) {
                        if (courseNames.indexOf(item.title) < 0) {
                            courseNames.push(item.title);
                        }
                        if (cities.indexOf(item.city) < 0) {
                            cities.push(item.city);
                        }
                        if (lectors.indexOf(item.lector) < 0) {
                            lectors.push(item.lector);
                        }
                    }
                }

                comboBoxDict['courses'].SetItems(courseNames.map(function (x) {
                    return {key: x, title: x};
                }));
                comboBoxDict['cities'].SetItems(cities.map(function (x) {
                    return {key: x, title: x};
                }));
                comboBoxDict['lectors'].SetItems(lectors.map(function (x) {
                    return {key: x, title: x};
                }));
            },
            itemsLoader: function (callback) {
                setTimeout(function () {
                    callback(testItems);
                }, 1000);
            }
        })[0];

        const dateLabel = $('.date-filter-label-outer');
        const calendar = $('.calendar-outer').coursesCalendar({
            buttonsContainer: '.calendar-header .paging-buttons',
            onSelect: function (date) {

                filters.date = date;

                dateLabel.find('.date').html(date.toLocaleDateString('ru-RU', {month: 'long', day: 'numeric'}));
                dateLabel.removeClass('hidden');

                ClearCourse();
                ClearCity();
                ClearLector();
                clearInno();

                ApplyFilter();

                ScrollToFilters();
            },
            toolTipTextFormatter: function (count) {
                return (count % 10 === 1 && count !== 11) ? ('доступен ' + count + ' курс') : ((count % 10 === 2 && count !== 12 || count % 10 === 3 && count !== 13) ? ('доступно ' + count + ' курса') : ('доступно ' + count + ' курсов'));
            },
            monthes: [
                <?php foreach ($arResult['MONTHES'] as $monthIndex => $month): ?>
                {
                    year: <?=(int)$month['year'];?>,
                    monthNum: <?=(int)$month['monthNum'];?>,
                    daysCount: <?=(int)$month['daysCount'];?>,
                    startWeekDay: <?=(int)$month['startWeekDay'];?>,
                    courses: coursesByMonth[<?=(int)$month['monthNum'];?>] ? coursesByMonth[<?=(int)$month['monthNum'];?>] : []
                }<?=($monthIndex != count($arResult['MONTHES'])) ? ',' : ''?>
                <?php endforeach;?>
            ]
        })[0];

        let filters = {
            date: null,
            innoeducation: false,
            innoonline: false,
            innobasic: false,
            innopro: false,
            courses: [],
            cities: [],
            lectors: []
        };

        function ClearDate() {
            filters.date = null;
            calendar.ClearSelection();
            dateLabel.addClass('hidden');
        }

        function ClearCourse() {
            filters.courses = [];
            comboBoxDict['courses'].SetValue([]);
        }

        function ClearCity() {
            filters.cities = [];
            comboBoxDict['cities'].SetValue([]);
        }

        function ClearLector() {
            filters.lectors = [];
            comboBoxDict['lectors'].SetValue([]);
        }

        function clearInno(){
            filters.innoeducation = false;
            filters.innopro = false;
            filters.innobasic = false;
            filters.innoonline = false;
            $('.innoeducation-label, .innobasic-label, .innopro-label, .innoonline-label').removeClass('active');
        }

        function UpInnoeducation() {
            filters.innoeducation = true;
            $('.innoeducation-label').addClass('active');
        }

        function UpInnoBasic() {
            filters.innobasic = true;
            $('.innobasic-label').addClass('active');
        }

        function UpInnoPro() {
            filters.innopro = true;
            $('.innopro-label').addClass('active');
        }

        function UpInnoOnline() {
            filters.innoonline = true;
            $('.innoonline-label').addClass('active');
        }

        $('.date-filter-label .cross-icon').click(function () {
            filters.date = null;
            ClearDate();
            ApplyFilter();
        });

        $('.innoeducation-label').click(function () {
            if (filters.innoeducation !== true) {
                ClearDate();
                ClearCourse();
                ClearCity();
                ClearLector();
                clearInno();
                UpInnoeducation();
                ApplyFilter();
            }
        });
        $('.innoeducation-label > span').click(function (e) {
            if (filters.innoeducation === true) {
                e.stopImmediatePropagation();
                clearInno();
                ApplyFilter();
            }
        });

        $('.innobasic-label').click(function () {
            if (filters.innobasic !== true) {
                ClearDate();
                ClearCourse();
                ClearCity();
                ClearLector();
                clearInno();
                UpInnoBasic();
                ApplyFilter();
            }
        });
        $('.innobasic-label > span').click(function (e) {
            if (filters.innobasic === true) {
                e.stopImmediatePropagation();
                clearInno();
                ApplyFilter();
            }
        });

        $('.innopro-label').click(function () {
            if (filters.innopro !== true) {
                ClearDate();
                ClearCourse();
                ClearCity();
                ClearLector();
                clearInno();
                UpInnoPro();
                ApplyFilter();
            }
        });
        $('.innopro-label > span').click(function (e) {
            if (filters.innopro === true) {
                e.stopImmediatePropagation();
                clearInno();
                ApplyFilter();
            }
        });

        $('.innoonline-label').click(function () {
            if (filters.innoonline !== true) {
                ClearDate();
                ClearCourse();
                ClearCity();
                ClearLector();
                clearInno();
                UpInnoOnline();
                ApplyFilter();
            }
        });
        $('.innoonline-label > span').click(function (e) {
            if (filters.innoonline === true) {
                e.stopImmediatePropagation();
                clearInno();
                ApplyFilter();
            }
        });

        $('.clear-filters').click(function () {
            ClearDate();
            ClearCourse();
            ClearCity();
            ClearLector();
            clearInno();

            ApplyFilter();
        });

        function ApplyFilter() {
            console.log(filters);
            console.log(333);

            const clearFilterLabel = $('.filters-panel .clear-filters-outer');
            if (filters.date
                || filters.innoeducation
                || filters.innobasic
                || filters.innoonline
                || filters.innopro
                || filters.courses && filters.courses.length > 0
                || filters.cities && filters.cities.length > 0
                || filters.lectors && filters.lectors.length > 0) {
                clearFilterLabel.removeClass('hidden');
            } else {
                clearFilterLabel.addClass('hidden');
            }

            filterGrid.Apply(filters);
        }

        $(document).on('click', '.search-course-button', function (event) {
            event.preventDefault();

            ClearDate();
            ClearCourse();
            ClearCity();
            ClearLector();
            clearInno();
            UpInnoeducation();
            UpInnoBasic();
            UpInnoPro();
            UpInnoOnline();

            ApplyFilter();
            ScrollToFilters();
        });
    });

</script>

<div class="courses-results">
    <div class="loading-label">
        <div class="loader">Loading...</div>
        <div class="title">Загрузка</div>
    </div>
    <div class="empty-label">
        <div class="empty-image"></div>
        <div class="title">Не нашли курсов</div>
        <div class="text">Попробуйте изменить или очистить фильтры</div>
        <button class="rounded-button green-button clear-filters"><span>очистить фильтр</span></button>
    </div>
    <div class="results">
    </div>
</div>

<?php $APPLICATION->IncludeComponent("inno:eventv3.requetst.form", "", []); ?>
<?php $APPLICATION->IncludeComponent("inno:eventv3.reviews-main", "", ["useCourseHref" => true]); ?>

<div class="lectors-gallery-outer" style="display: none">
    <div class="lectors-gallery-header gallery-header-with-additional-text">
        <h2 class="course-header">
            <a href="/lecturers/">Все лекторы
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
                    <path d="M26.1773 21.0101C26.7352 20.4521 26.7351 19.5475 26.1772 18.9897L18.1793 10.9931C17.6214 10.4353 16.717 10.4354 16.1591 10.9932L15.8227 11.3297C15.2648 11.8876 15.2648 12.7921 15.8227 13.35L21.4682 18.9956C22.0264 19.5538 22.0261 20.4589 21.4675 21.0166L15.8242 26.6513C15.2656 27.2091 15.2652 28.1142 15.8234 28.6724L16.159 29.008C16.7169 29.5659 17.6214 29.5659 18.1793 29.008L26.1773 21.0101Z"></path>
                </svg>
            </a>
        </h2>
        <span class="text">Наши лекторы делятся знаниями и опытом, которые не найти в интернете. Получите эксклюзивные знания от лучших в своей области!</span>
        <span class="paging-buttons"></span>
    </div>
    <div class="lectors-gallery">
        <?php foreach ($arResult['LECTORS'] as $lector): ?>
            <div class="gallery-item lector">
                <div class="lector-photo"
                     style="background-image: url('<?= $lector['PREVIEW_PICTURE']['SRC'] ?>');"></div>
                <div class="lector-name"><?= $lector['NAME'] ?></div>
                <div class="lector-position"><?= $lector['LECTOR_POSITION_VALUE'] ?></div>
                <a class="rounded-button green-button course-order-button"
                   href="<?= $lector['DETAIL_PAGE_URL'] ?>"><span>подробнее</span></a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<script>
    $(document).ready(function () {
        const reviewGallery = new ContinuousGallery('.lectors-gallery', '.lectors-gallery-header .paging-buttons');

        const timerId = setTimeout(() => {
            document.querySelector('.lectors-gallery-outer').removeAttribute('style')
        }, 100)
    });
</script>


<div class="faq-outer">
    <h2 class="course-header">ЧАСТО ЗАДАВАЕМЫЕ ВОПРОСЫ</h2>
    <div class="faq">
        <?php foreach ($arResult['FAQ'] as $question): ?>
            <div>
                <h3><?= $question['NAME'] ?><span class="open"></span><span class="close"></span>
                </h3>
                <div>
                    <?= $question['PREVIEW_TEXT'] ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<script>
    $(document).ready(function () {
        $('.faq div').click(function () {
            const e = $(this);
            if (e.hasClass('active')) {
                e.removeClass('active');
            } else {
                e.addClass('active');
            }
        })
    });
</script>

<div class="all-courses-outer">
    <h2 class="course-header">ВСЕ КУРСЫ</h2>
    <div class="courses">
        <?php foreach ($arResult['COURSES_ALL'] as $course): ?>
            <a href="<?= $course['DETAIL_PAGE_URL'] ?>"><?= $course['NAME'] ?></a>
        <?php endforeach; ?>
    </div>
</div>
<div class="seo-text">
<p>Современная стоматология &ndash; это стремительно развивающаяся отрасль, которая требует от специалистов постоянного совершенствования знаний и навыков. Потому обучение для стоматологов остается всегда актуальным. Предложенные у нас на официальном сайте курсы по имплантологии в Москве предлагают широкий выбор образовательных программ, которые помогут каждому специалисту освоить передовые технологии и повысить уровень профессиональной подготовки.</p>
<p>Вне зависимости от начальных навыков, уровня практики и иных параметров, наши лекторы предоставляют тщательно проработанные программы обучения, тем самым гарантируя участникам курсов поистине высококачественный результат прохождения обучения для стоматологов.</p>
<h2>Курсы по имплантологии в Москве</h2>
<p>Для опытных специалистов в имплантологии и тех, кто стремится повысить свои профессиональные навыки, мы предлагаем специализированные курсы по имплантологии, которые ориентированы как на начинающих, так и на опытных стоматологов. Тщательно проработанные программы включают изучение всех этапов работы с имплантатами: от диагностики и планирования до хирургической установки и протезирования. При этом особое внимание уделяется практике: слушатели получают возможность не просто прослушивать обучающий материал от опытных лекторов, но и полноценно отработать полученные навыки на практике.</p>
<h2>Почему стоит выбрать курсы по имплантологии в Москве у нас?</h2>
<ul>
<li>Углубленное изучение работы с имплантами на системе Инно Имплант.</li>
<li>Практические занятия с использованием современных технологий.</li>
<li>Поддержка опытных преподавателей &ndash; практикующих стоматологов и имплантологов.</li>
</ul>
<p>Благодаря высокому профессионализму наших лекторов, а также их большому практическому опыту и постоянному повышению профессиональных навыков, курсы по имплантологии в Москве с нашей компанией станут действительно выгодным вложением для современных врачей в свои профессиональные навыки.</p>
<h2>Обучение по стоматологии</h2>
<p>Для тех специалистов, которые желают расширить свою профессиональную компетенцию, улучшить профессиональные навыки и получить возможность предложить своим пациентам более расширенный комплекс стоматологических услуг, при этом гарантируя высокое качество осуществляемого лечения, у нас также доступны программы обучения в следующих областях:</p>
<ul>
<li>Протезирование, включающее современные методы восстановления зубных рядов, работу с инновационными материалами и конструкциями.</li>
<li>Эстетическая стоматология, в которую входят основы и новые подходы к созданию идеальной улыбки.</li>
<li>Хирургическая стоматология, предполагающая изучение передовых методов и технологий для сложных клинических случаев.</li>
<li>Пародонтология &ndash; диагностика и лечение заболеваний тканей пародонта.</li>
</ul>
<p>Стоит отметить, что каждое обучение для стоматологов сочетает в себе теоретическую и практическую части, что позволяет стоматологам сразу применять новые знания в своей практике.</p>
<h2>Почему стоит выбрать обучение по стоматологии у нас?</h2>
<ul>
<li>Обучение проводят ведущие эксперты в области стоматологии, обладающие многолетним опытом работы и преподавания.</li>
<li>Мы предоставляем актуальную информацию о новых технологиях и тенденциях в стоматологии.</li>
<li>Теория дополняется практическими занятиями, разбором клинических случаев и мастер-классами.</li>
<li>Курсы проводятся в Москве, в современных учебных центрах, оснащенных всем необходимым оборудованием.</li>
</ul>
<p>Но главной отличительной особенностью является то, что все наши образовательные программы подходят для стоматологов любых специализаций, вне зависимости от практического опыта. Наше обучение по стоматологии актуально для специалистов в стоматологии &ndash; терапевтов, ортопедов, хирургов, пародонтологов, а также студентов и интернов. Мы поможем не просто повысить квалификацию, но также и освоить новые методики лечения, чтобы помочь каждому специалисту действительно добиться продуктивного карьерного роста.</p>
<p>А для максимального удобства и возможности выбора курсов по стоматологии каждому специалисту, у нас также представлена возможность обучения в различных форматах, включая очные курсы, онлайн-обучение и даже прохождение индивидуальных консультаций. Это дает возможность каждому специалисту получать поистине эффективные навыки и знания в профессии, чтобы успешно интегрировать их в свою повседневную практику.</p>
<h2>Как пройти курсы по стоматологии?</h2>
<p>На нашем сайте можно найти актуальное расписание курсов и полное описание всех образовательных программ. Чтобы записаться на обучение для стоматологов, достаточно выбрать интересующее направление, заполнить форму и дождаться подтверждения от нашего менеджера.</p>
<p>Так, обучение по стоматологии вместе с нами &ndash; это возможность освоить новые технологии, улучшить качество оказываемых услуг и стать поистине востребованным специалистом. Вложите в свое профессиональное развитие сегодня, чтобы добиться успеха завтра!</p>
</div>
</div>
