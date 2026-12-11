<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die(); ?>

<?php
$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addCss(SITE_TEMPLATE_PATH . '/css/main.css');
$asset->addCss(SITE_TEMPLATE_PATH . '/css/courses_main.css');
$asset->addCss(SITE_TEMPLATE_PATH . '/css/courses.css');

$asset->addJs(SITE_TEMPLATE_PATH . '/js/courses_main.js');
$asset->addJs(SITE_TEMPLATE_PATH . '/js/courses.js');
?>

<div class="separate-block top-banner">
    <div class="left-banner">
        <h1>INNOEDUCATION: Старт продаж курсов!</h1>
        <div class="left-banner-carousel"></div>
        <script>$('.left-banner-carousel').transparentTextCarousel( { "items": ["Авторские курсы по стоматологии от лучших экспертов", "Современные методики и практические занятия", "Официальная сертификация по окончанию обучения"], interval : 3000 } );</script>
        <a class="half-rounded-button transparent-white-button search-course-button">Подобрать курс</a>
    </div>
    
    <div class="right-banner">
        <!-- ! Slider main container -->
        <div class="swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="back-image" style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/_tmp/cb.png')" alt=""></div>
                    <div class="content">
                        <div class="text">
                            <p>Идет набор</p>
                            <h2>Базовый курс.<br/>Дентальная имплантология.</h2>
                            <p>Изучите базовые принципы и методы дентальной имплантологии, получите практический опыт установки имплантов и постоперационного ухода.</p>
                            <div class="main-info">
                                <div class="info info-date"><div>дата</div><div>23-25 сентября</div></div>
                                <div class="info info-time"><div>время</div><div>с 12:00 до 17:00</div></div>
                                <div class="info info-city"><div>город</div><div>Москва</div></div>
                                <div class="info info-price"><div>цена</div><div>от 15 000 ₽</div></div>
                            </div>
                        </div>
                        <a class="half-rounded-button transparent-white-button" href="education/kurs1/">Подробная программа</a>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="back-image" style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/_tmp/cb.png')" alt=""></div>
                    <div class="content">
                        <div class="text">
                            <p>Идет набор</p>
                            <h2>Базовый курс.<br/>Дентальная имплантология.</h2>
                            <p>Изучите базовые принципы и методы дентальной имплантологии, получите практический опыт установки имплантов и постоперационного ухода.</p>
                            <div class="main-info">
                                <div class="info info-date"><div>дата</div><div>23-25 сентября</div></div>
                                <div class="info info-time"><div>время</div><div>с 12:00 до 17:00</div></div>
                                <div class="info info-city"><div>город</div><div>Москва</div></div>
                                <div class="info info-price"><div>цена</div><div>от 15 000 ₽</div></div>
                            </div>
                        </div>
                        <a class="half-rounded-button transparent-white-button" href="education/kurs1/">Подробная программа</a>
                    </div>
                </div> 
                <div class="swiper-slide">
                    <div class="back-image" style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/_tmp/cb.png')" alt=""></div>
                    <div class="content">
                        <div class="text">
                            <p>Идет набор</p>
                            <h2>Базовый курс.<br/>Дентальная имплантология.</h2>
                            <p>Изучите базовые принципы и методы дентальной имплантологии, получите практический опыт установки имплантов и постоперационного ухода.</p>
                            <div class="main-info">
                                <div class="info info-date"><div>дата</div><div>23-25 сентября</div></div>
                                <div class="info info-time"><div>время</div><div>с 12:00 до 17:00</div></div>
                                <div class="info info-city"><div>город</div><div>Москва</div></div>
                                <div class="info info-price"><div>цена</div><div>от 15 000 ₽</div></div>
                            </div>
                        </div>
                        <a class="half-rounded-button transparent-white-button" href="education/kurs1/">Подробная программа</a>
                    </div>
                </div>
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
                    clickable:true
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
    <span class="text">Для вашего удобства мы создали календарь с датами курсов.<br />Фильтры ниже помогут вам выбрать курс по интересующим вас параметрам.</span>
    <span class="paging-buttons"></span>
</div>
<div class="calendar-outer"></div>

<div class="filters-panel">
    <div class="clear-filters-outer hidden"><div class="clear-filters"></div></div>
    <div class="date-filter-label-outer hidden"><div class="date-filter-label"><span class="date"></span><span class="cross-icon"></span></div></div>
    <ul class="course-filter" name="courses" header="курс" mobile-header="Выберите курс" min-item-height="64">
    </ul>

    <ul class="course-filter" name="cities" header="город" mobile-header="Выберите город" min-item-height="33" align-items="center">
    </ul>

    <ul class="course-filter" name="lectors" header="лектор" mobile-header="Выберите лектора" min-item-height="48" align-items="center">
    </ul>

    <div class="innoeducation-label"><div class="active-background"></div>INNOEDUCATION<span class="cross-icon"></span></div>
</div>

<script>

    //TODO: remove
    const testItems = [
                    {
                        courseId: "1",
                        hasInstallmentPlan: true,
                        forBeginners: false,
                        innoeducation: false,
                        image: '/local/templates/inno-2025/images/_tmp/a1.png',
                        title: 'Основы имплантологического лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f1.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 9,
                            day: 15
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Москва',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "2",
                        hasInstallmentPlan: false,
                        forBeginners: true,
                        innoeducation: true,
                        image: '/local/templates/inno-2025/images/_tmp/thumb/p3.jpg',
                        title: 'Основы "имплантологического" лечения и мягкотканной аугментации. 2',
                        lector: 'Иванов И.И.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f2.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 9,
                            day: 1
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Казань',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "1",
                        hasInstallmentPlan: true,
                        forBeginners: false,
                        innoeducation: false,
                        image: '/local/templates/inno-2025/images/_tmp/a1.png',
                        title: 'Основы имплантологического лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f1.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 10,
                            day: 4
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Москва',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "2",
                        hasInstallmentPlan: false,
                        forBeginners: true,
                        innoeducation: true,
                        image: '/local/templates/inno-2025/images/_tmp/thumb/p3.jpg',
                        title: 'Основы "имплантологического" лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f2.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 10,
                            day: 4
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Москва',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "1",
                        hasInstallmentPlan: true,
                        forBeginners: false,
                        innoeducation: false,
                        image: '/local/templates/inno-2025/images/_tmp/a1.png',
                        title: 'Основы имплантологического лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f1.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 10,
                            day: 4
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Пермь',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "2",
                        hasInstallmentPlan: false,
                        forBeginners: true,
                        innoeducation: true,
                        image: '/local/templates/inno-2025/images/_tmp/thumb/p3.jpg',
                        title: 'Основы "имплантологического" лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f2.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 10,
                            day: 4
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Москва',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "1",
                        hasInstallmentPlan: true,
                        forBeginners: false,
                        innoeducation: false,
                        image: '/local/templates/inno-2025/images/_tmp/a1.png',
                        title: 'Основы имплантологического лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f1.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 10,
                            day: 4
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Москва',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "2",
                        hasInstallmentPlan: false,
                        forBeginners: true,
                        innoeducation: true,
                        image: '/local/templates/inno-2025/images/_tmp/thumb/p3.jpg',
                        title: 'Основы "имплантологического" лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f2.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 10,
                            day: 4
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Москва',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "1",
                        hasInstallmentPlan: true,
                        forBeginners: false,
                        innoeducation: false,
                        image: '/local/templates/inno-2025/images/_tmp/a1.png',
                        title: 'Основы имплантологического лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f1.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 10,
                            day: 4
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Москва',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "2",
                        hasInstallmentPlan: false,
                        forBeginners: true,
                        innoeducation: true,
                        image: '/local/templates/inno-2025/images/_tmp/thumb/p3.jpg',
                        title: 'Основы "имплантологического" лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f2.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 10,
                            day: 4
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Москва',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "1",
                        hasInstallmentPlan: true,
                        forBeginners: false,
                        innoeducation: false,
                        image: '/local/templates/inno-2025/images/_tmp/a1.png',
                        title: 'Основы имплантологического лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f1.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 10,
                            day: 4
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Москва',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "2",
                        hasInstallmentPlan: false,
                        forBeginners: true,
                        innoeducation: true,
                        image: '/local/templates/inno-2025/images/_tmp/thumb/p3.jpg',
                        title: 'Основы "имплантологического" лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f2.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 10,
                            day: 4
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Москва',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "1",
                        hasInstallmentPlan: true,
                        forBeginners: false,
                        innoeducation: false,
                        image: '/local/templates/inno-2025/images/_tmp/a1.png',
                        title: 'Основы имплантологического лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f1.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 10,
                            day: 4
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Москва',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "2",
                        hasInstallmentPlan: false,
                        forBeginners: true,
                        innoeducation: true,
                        image: '/local/templates/inno-2025/images/_tmp/thumb/p3.jpg',
                        title: 'Основы "имплантологического" лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f2.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 10,
                            day: 4
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Москва',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "1",
                        hasInstallmentPlan: true,
                        forBeginners: false,
                        innoeducation: false,
                        image: '/local/templates/inno-2025/images/_tmp/a1.png',
                        title: 'Основы имплантологического лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f1.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 10,
                            day: 4
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Москва',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "2",
                        hasInstallmentPlan: false,
                        forBeginners: true,
                        innoeducation: true,
                        image: '/local/templates/inno-2025/images/_tmp/thumb/p3.jpg',
                        title: 'Основы "имплантологического" лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f2.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 10,
                            day: 4
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Москва',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "1",
                        hasInstallmentPlan: true,
                        forBeginners: false,
                        innoeducation: false,
                        image: '/local/templates/inno-2025/images/_tmp/a1.png',
                        title: 'Основы имплантологического лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f1.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 10,
                            day: 4
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Москва',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                    {
                        courseId: "2",
                        hasInstallmentPlan: false,
                        forBeginners: true,
                        innoeducation: true,
                        image: '/local/templates/inno-2025/images/_tmp/thumb/p3.jpg',
                        title: 'Основы "имплантологического" лечения и мягкотканной аугментации.',
                        lector: 'Хурцилава С.Г.',
                        lectorImage: '/local/templates/inno-2025/images/_tmp/f2.png',
                        lectorPosition: 'Практикующий врач- имлантолог, стоматолог- хирург, пародонтолог.',
                        lectorHref: '/lector',
                        date: {
                            year: 2024,
                            month: 10,
                            day: 4
                        },
                        dateTimeForSending: '04.10.2024',
                        time: {
                            from: {
                                hour: 9,
                                minutes: 50
                            },
                            to: {
                                hour: 20,
                                minutes: 0
                            }
                        },
                        city: 'Москва',
                        price: 28000,
                        currency: '₽',
                        href: '/education/kurs1/'
                    },
                ];
    const coursesByMonth = {};
    for(const day of testItems) {
        if(!coursesByMonth[day.date.month]) {
            coursesByMonth[day.date.month] = [];
        }

        let found = false;
        for(let dd of coursesByMonth[day.date.month]) {
            if(dd.day === day.date.day) {
                dd.count++;
                found = true;
                break;
            }
        }
        
        if(found !== true) {
            coursesByMonth[day.date.month].push({day: day.date.day, count: 1});
        }
    }

    //TODO: end remove


    function ScrollToFilters() {
        $('html, body').animate({ scrollTop: $(".filters-panel").offset().top - 20 }, 0);
    }

    $( document ).ready(function() {

        const comboBoxes = $('.filters-panel .course-filter').multiComboBox( {
            onSelect: function(name, items) {
                filters[name] = items;
                ApplyFilter();
            }
        } );
        let comboBoxDict = {};
        for(const cb of comboBoxes) {
            comboBoxDict[cb.GetName()] = cb;
        }

        
        const filterGrid = $('.courses-results').coursesFilterGrid({
            alwaysVisibleCount: 9,
            onDataLoaded: function(items) {
                let courseNames = [];
                let cities = [];
                let lectors = [];
                if(items && items.length > 0) {
                    for(const item of items) {
                        if(courseNames.indexOf(item.title) < 0) {
                            courseNames.push(item.title);
                        }
                        if(cities.indexOf(item.city) < 0) {
                            cities.push(item.city);
                        }
                        if(lectors.indexOf(item.lector) < 0) {
                            lectors.push(item.lector);
                        }
                    }
                }

                comboBoxDict['courses'].SetItems(courseNames.map(function(x) { return {key: x, title: x}; }));
                comboBoxDict['cities'].SetItems(cities.map(function(x) { return {key: x, title: x}; }));
                comboBoxDict['lectors'].SetItems(lectors.map(function(x) { return {key: x, title: x}; }));
            },
            itemsLoader: function(callback) {
                setTimeout(function() { callback(testItems); }, 1000);
            }
        })[0];

        const dateLabel = $('.date-filter-label-outer');
        const calendar = $('.calendar-outer').coursesCalendar({
            buttonsContainer: '.calendar-header .paging-buttons',
            onSelect: function(date) {

                filters.date = date;
                
                dateLabel.find('.date').html(date.toLocaleDateString('ru-RU', { month: 'long',  day: 'numeric' }));
                dateLabel.removeClass('hidden');

                ClearCourse();
                ClearCity();
                ClearLector();
                ClearInnoeducation();

                ApplyFilter();

                ScrollToFilters();
            },
            toolTipTextFormatter: function(count) { return (count % 10 === 1 && count !== 11) ? ('доступен ' + count + ' курс') : ((count % 10 === 2 && count !== 12 || count % 10 === 3 && count !== 13) ? ('доступно ' + count + ' курса') : ('доступно ' + count + ' курсов')); },
            monthes: [
                {
                    year: 2024,
                    monthNum: 9,
                    daysCount: 30,
                    startWeekDay: 7,
                    courses: coursesByMonth[9] ? coursesByMonth[9] : []
                },
                {
                    year: 2024,
                    monthNum: 10,
                    daysCount: 31,
                    startWeekDay: 2,
                    courses: coursesByMonth[10] ? coursesByMonth[10] : []
                },
                {
                    year: 2024,
                    monthNum: 11,
                    daysCount: 30,
                    startWeekDay: 5,
                    courses: coursesByMonth[11] ? coursesByMonth[11] : []
                },
                {
                    year: 2024,
                    monthNum: 12,
                    daysCount: 31,
                    startWeekDay: 7,
                    courses: coursesByMonth[12] ? coursesByMonth[12] : []
                },
                {
                    year: 2025,
                    monthNum: 1,
                    daysCount: 31,
                    startWeekDay: 3,
                    courses: coursesByMonth[1] ? coursesByMonth[1] : []
                },
                {
                    year: 2025,
                    monthNum: 2,
                    daysCount: 28,
                    startWeekDay: 6,
                    courses: coursesByMonth[2] ? coursesByMonth[2] : []
                },
                {
                    year: 2025,
                    monthNum: 3,
                    daysCount: 31,
                    startWeekDay: 6,
                    courses: coursesByMonth[3] ? coursesByMonth[3] : []
                },
            ]
        })[0];

        let filters = {
            date: null,
            innoeducation: false,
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

        function UpInnoeducation() {
            filters.innoeducation = true;
            $('.innoeducation-label').addClass('active');
        }

        function ClearInnoeducation() {
            filters.innoeducation = false;
            $('.innoeducation-label').removeClass('active');
        }

        $('.date-filter-label .cross-icon').click(function() {
            filters.date = null;
            ClearDate();
            ApplyFilter();
        });

        $('.innoeducation-label').click(function() {
            if(filters.innoeducation !== true) {
                ClearDate();
                ClearCourse();
                ClearCity();
                ClearLector();
                UpInnoeducation();
                ApplyFilter();
            }
        });
        $('.innoeducation-label > span').click(function(e) {
            if(filters.innoeducation === true) {
                e.stopImmediatePropagation();
                ClearInnoeducation();
                ApplyFilter();
            }
        });

        $('.clear-filters').click(function() {            
            ClearDate();            
            ClearCourse();
            ClearCity();
            ClearLector();
            ClearInnoeducation();

            ApplyFilter();
        });        

        function ApplyFilter() {
            console.log(filters);

            const clearFilterLabel = $('.filters-panel .clear-filters-outer');
            if(filters.date
                || filters.innoeducation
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
            UpInnoeducation();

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

<? $APPLICATION->IncludeComponent("inno:eventv3.requetst.form","",Array()); ?>
<? $APPLICATION->IncludeComponent("inno:eventv3.reviews","",Array("useCourseHref" => true)); ?>


<div class="lectors-gallery-outer">
    <div class="lectors-gallery-header gallery-header-with-additional-text">
        <h2 class="course-header">
            <a href="/lecturers/">Все лекторы 
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none"><path d="M26.1773 21.0101C26.7352 20.4521 26.7351 19.5475 26.1772 18.9897L18.1793 10.9931C17.6214 10.4353 16.717 10.4354 16.1591 10.9932L15.8227 11.3297C15.2648 11.8876 15.2648 12.7921 15.8227 13.35L21.4682 18.9956C22.0264 19.5538 22.0261 20.4589 21.4675 21.0166L15.8242 26.6513C15.2656 27.2091 15.2652 28.1142 15.8234 28.6724L16.159 29.008C16.7169 29.5659 17.6214 29.5659 18.1793 29.008L26.1773 21.0101Z"></path></svg>
            </a>
        </h2>
        <span class="text">Наши лекторы делятся знаниями и опытом, которые не найти в интернете. Получите эксклюзивные знания от лучших в своей области!</span>
        <span class="paging-buttons"></span>
    </div>
    <div class="lectors-gallery">
        <div class="gallery-item lector">
            <div class="lector-photo" style="background-image: url('/local/templates/inno-2025/images/_tmp/r1.png');"></div>
            <div class="lector-name">Вольберг Роман Вячеславович</div>
            <div class="lector-position">Практикующий врач-имплантолог, хирург- стоматолог, пародонтолог</div>
            <a class="rounded-button green-button course-order-button" href="/lecturers/lysenko"><span>подробнее</span></a>
        </div>
        <div class="gallery-item lector">
            <div class="lector-photo" style="background-image: url('/local/templates/inno-2025/images/_tmp/r2.png');"></div>
            <div class="lector-name">Лысенко Анна Валерьевна</div>
            <div class="lector-position">К.м.н., доцент кафедры стоматологии общей практики, заведующий курсом хирург- стоматолог, пародонтолог</div>
            <a class="rounded-button green-button course-order-button" href="/lecturers/lysenko"><span>подробнее</span></a>
        </div>
        <div class="gallery-item lector">
            <div class="lector-photo" style="background-image: url('/local/templates/inno-2025/images/_tmp/r1.png');"></div>
            <div class="lector-name">Вольберг Роман Вячеславович</div>
            <div class="lector-position">Практикующий врач-имплантолог, хирург- стоматолог, пародонтолог</div>
            <a class="rounded-button green-button course-order-button" href="/lecturers/lysenko"><span>подробнее</span></a>
        </div>
        <div class="gallery-item lector">
            <div class="lector-photo" style="background-image: url('/local/templates/inno-2025/images/_tmp/r2.png');"></div>
            <div class="lector-name">Лысенко Анна Валерьевна</div>
            <div class="lector-position">К.м.н., доцент кафедры стоматологии общей практики, заведующий курсом хирург- стоматолог, пародонтолог</div>
            <a class="rounded-button green-button course-order-button" href="/lecturers/lysenko"><span>подробнее</span></a>
        </div>
        <div class="gallery-item lector">
            <div class="lector-photo" style="background-image: url('/local/templates/inno-2025/images/_tmp/r1.png');"></div>
            <div class="lector-name">Вольберг Роман Вячеславович</div>
            <div class="lector-position">Практикующий врач-имплантолог, хирург- стоматолог, пародонтолог</div>
            <a class="rounded-button green-button course-order-button" href="/lecturers/lysenko"><span>подробнее</span></a>
        </div>
        <div class="gallery-item lector">
            <div class="lector-photo" style="background-image: url('/local/templates/inno-2025/images/_tmp/r2.png');"></div>
            <div class="lector-name">Лысенко Анна Валерьевна</div>
            <div class="lector-position">К.м.н., доцент кафедры стоматологии общей практики, заведующий курсом хирург- стоматолог, пародонтолог</div>
            <a class="rounded-button green-button course-order-button" href="/lecturers/lysenko"><span>подробнее</span></a>
        </div>
        <div class="gallery-item lector">
            <div class="lector-photo" style="background-image: url('/local/templates/inno-2025/images/_tmp/r1.png');"></div>
            <div class="lector-name">Вольберг Роман Вячеславович</div>
            <div class="lector-position">Практикующий врач-имплантолог, хирург- стоматолог, пародонтолог</div>
            <a class="rounded-button green-button course-order-button" href="/lecturers/lysenko"><span>подробнее</span></a>
        </div>
        <div class="gallery-item lector">
            <div class="lector-photo" style="background-image: url('/local/templates/inno-2025/images/_tmp/r2.png');"></div>
            <div class="lector-name">Лысенко Анна Валерьевна</div>
            <div class="lector-position">К.м.н., доцент кафедры стоматологии общей практики, заведующий курсом хирург- стоматолог, пародонтолог</div>
            <a class="rounded-button green-button course-order-button" href="/lecturers/lysenko"><span>подробнее</span></a>
        </div>
        <div class="gallery-item lector">
            <div class="lector-photo" style="background-image: url('/local/templates/inno-2025/images/_tmp/r1.png');"></div>
            <div class="lector-name">Вольберг Роман Вячеславович</div>
            <div class="lector-position">Практикующий врач-имплантолог, хирург- стоматолог, пародонтолог</div>
            <a class="rounded-button green-button course-order-button" href="/lecturers/lysenko"><span>подробнее</span></a>
        </div>
        <div class="gallery-item lector">
            <div class="lector-photo" style="background-image: url('/local/templates/inno-2025/images/_tmp/r2.png');"></div>
            <div class="lector-name">Лысенко Анна Валерьевна</div>
            <div class="lector-position">К.м.н., доцент кафедры стоматологии общей практики, заведующий курсом хирург- стоматолог, пародонтолог</div>
            <a class="rounded-button green-button course-order-button" href="/lecturers/lysenko"><span>подробнее</span></a>
        </div>
        <div class="gallery-item lector">
            <div class="lector-photo" style="background-image: url('/local/templates/inno-2025/images/_tmp/r1.png');"></div>
            <div class="lector-name">Вольберг Роман Вячеславович</div>
            <div class="lector-position">Практикующий врач-имплантолог, хирург- стоматолог, пародонтолог</div>
            <a class="rounded-button green-button course-order-button" href="/lecturers/lysenko"><span>подробнее</span></a>
        </div>
        <div class="gallery-item lector">
            <div class="lector-photo" style="background-image: url('/local/templates/inno-2025/images/_tmp/r2.png');"></div>
            <div class="lector-name">Лысенко Анна Валерьевна</div>
            <div class="lector-position">К.м.н., доцент кафедры стоматологии общей практики, заведующий курсом хирург- стоматолог, пародонтолог</div>
            <a class="rounded-button green-button course-order-button" href="/lecturers/lysenko"><span>подробнее</span></a>
        </div>
    </div>
</div>
<script>      
    $( document ).ready(function() {
        const reviewGallery = new ContinuousGallery('.lectors-gallery', '.lectors-gallery-header .paging-buttons');
    });
</script>


<div class="faq-outer">
    <h2 class="course-header">ЧАСТО ЗАДАВАЕМЫЕ ВОПРОСЫ</h2>
    <div class="faq">
        <div>
            <h3>Кто проводит курсы для стоматологов-хирургов?<span class="open"></span><span class="close"></span></h3>
            <div>Наши курсы проводят опытные специалисты с многолетней практикой в хирургической стоматологии. Каждый лектор является признанным экспертом в своей области, с обширным опытом проведения имплантационных операций и преподавательской деятельности.</div>
        </div>
        <div>
            <h3>Какие практические навыки можно получить на курсах?<span class="open"></span><span class="close"></span></h3>
            <div>Наши курсы проводят опытные специалисты с многолетней практикой в хирургической стоматологии. Каждый лектор является признанным экспертом в своей области, с обширным опытом проведения имплантационных операций и преподавательской деятельности.</div>
        </div>
        <div>
            <h3>Где проходят курсы для стоматологов-хирургов?<span class="open"></span><span class="close"></span></h3>
            <div>Наши курсы проводят опытные специалисты с многолетней практикой в хирургической стоматологии. Каждый лектор является признанным экспертом в своей области, с обширным опытом проведения имплантационных операций и преподавательской деятельности.</div>
        </div>
        <div>
            <h3>Какие документы выдаются по завершению курса?<span class="open"></span><span class="close"></span></h3>
            <div>Наши курсы проводят опытные специалисты с многолетней практикой в хирургической стоматологии. Каждый лектор является признанным экспертом в своей области, с обширным опытом проведения имплантационных операций и преподавательской деятельности.</div>
        </div>
        <div>
            <h3>Какие требования предъявляются к участникам курсов?<span class="open"></span><span class="close"></span></h3>
            <div>Наши курсы проводят опытные специалисты с многолетней практикой в хирургической стоматологии. Каждый лектор является признанным экспертом в своей области, с обширным опытом проведения имплантационных операций и преподавательской деятельности.</div>
        </div>
    </div>
</div>
<script>      
    $( document ).ready(function() {
        $('.faq div').click(function() {
            const e = $(this);
            if(e.hasClass('active')) {
                e.removeClass('active');
            }
            else {
                e.addClass('active');
            }
        })
    });
</script>

<div class="all-courses-outer">
    <h2 class="course-header">ВСЕ КУРСЫ</h2>
    <div class="courses">
        <a href="/course">Основы имплантологического лечения  и мягкотканной аугментации.</a>
        <a href="/course">All-on-4. Успешный протокол тотальной имплантации. Цифровые и аналоговые инструменты.</a>
        <a href="/course">Дентальная имплантология. Базовый курс.</a>
        <a href="/course">Протоколы костной пластики челюстей и регенерации мягких тканей в области дентальных имплантатов.</a>
        <a href="/course">Работа с имплантатами концепции Tissue Level. Безграничные возможности на каждый день.</a>
        <a href="/course">Практический курс. Костная пластика.</a>
        <a href="/course">Дентальная имплантология. Базовый курс</a>
        <a href="/course">Клинический успех в тотальной имплантологической практике.</a>
        <a href="/course">Прогнозируемая костная пластика в дентальной имплантологии. Протоколы минимизации осложнений.</a>
        <a href="/course">Основы имплантологического лечения и мягкотканной аугментации.</a>
        <a href="/course">Фундаментальный курс по имплантации. Ортопедический этап.</a>
        <a href="/course">Углубленный курс «Пластика мягких тканей в области имплантатов».</a>
        <a href="/course">Фундаментальный курс по имплантации. Хирургический и ортопедический этап.</a>
        <a href="/course">Протезирование с опорой на имплантаты. От планирования к реализации. Курс для продвинутых.</a>
        <a href="/course">Синус-лифтинг.</div>
    </div>
</div>