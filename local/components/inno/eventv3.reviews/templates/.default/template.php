<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die(); ?>

<?php
$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addCss(SITE_TEMPLATE_PATH . '/css/course_reviews.css');
$asset->addJs(SITE_TEMPLATE_PATH . '/js/course_reviews.js');
?>


<div class="gallery-header reviews-gallery-header">
    <h2 class="course-header">Отзывы участников</h2><span class="paging-buttons"></span>
</div>
<div class="reviews-gallery">
    <div class="gallery-item review">
        <div class="author-photo" style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/_tmp/r1.png');"></div>
        <div class="review-title">
            <div class="author">Мария Я.</div>
            <?php if($arParams['useCourseHref'] && $arParams['useCourseHref'] === true): ?>
                <div class="course-title">Курс <a href="/education/kurs1/">Протоколы костной пластики челюстей и регенерации мягких тканей в области дентальных имплантатов.</a></div>
           <? else: ?>
                <div class="course-title">Курс Протоколы костной пластики челюстей и регенерации мягких тканей в области дентальных имплантатов.</div>
            <?php endif; ?>
            <div class="rating">
                <span class="rating-star"></span>
                <span class="rating-star"></span>
                <span class="rating-star"></span>
                <span class="rating-star"></span>
                <span class="rating-star"></span>
            </div>
        </div>
        <div class="review-body">
            <p>Программа была насыщенной и информативной. Лектор настоящий профессионал, делился как теорией, так и практическими советами. Особенно полезной оказалась практика с цифровыми и аналоговыми инструментами. Это дало мне уверенность и навыки, которые я уже применяю в своей работе.</p>
            <p>Организация мероприятия была на высшем уровне, а общение с коллегами — дополнительным бонусом.</p>
            <p>Рекомендую этот курс всем, кто хочет совершенствоваться в имплантологии!</p>
        </div>
    </div>

    <div class="gallery-item review">
        <div class="author-photo" style="background-image: url('<?=SITE_TEMPLATE_PATH?>/images/_tmp/r2.png');"></div>
        <div class="review-title">
            <div class="author">Дмитрий Т.</div>
            <?php if($arParams['useCourseHref'] && $arParams['useCourseHref'] === true): ?>
                <div class="course-title">Курс <a href="/education/kurs1/">Протоколы костной пластики челюстей и регенерации мягких тканей в области дентальных имплантатов.</a></div>
            <? else: ?>
                <div class="course-title">Курс Протоколы костной пластики челюстей и регенерации мягких тканей в области дентальных имплантатов.</div>
            <?php endif; ?>
            <div class="rating">
                <span class="rating-star"></span>
                <span class="rating-star"></span>
            </div>
        </div>
        <div class="review-body">
            <p>Курс был великолепным и дал много полезных знаний. Лектор — настоящий профессионал, объяснял всё понятно и доступно, делился своими практическими наработками.</p>
            <p>Особенно понравилась практическая часть, где мы отрабатывали техники имплантации на моделях. Это дало мне уверенность в своих навыках и готовность применять их в работе. Организация курса была на высоком уровне: удобное расписание и современное оборудование.</p>
        </div>
    </div>

</div>
<script>      
    $( document ).ready(function() {
        const reviewGallery = new ContinuousGallery('.reviews-gallery', '.reviews-gallery-header .paging-buttons');
    });
</script>