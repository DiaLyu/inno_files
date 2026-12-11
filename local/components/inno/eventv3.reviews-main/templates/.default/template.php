<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * @var array $arResult
 * @global CMain $APPLICATION
 */
?>
<?php
$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addCss(SITE_TEMPLATE_PATH . '/css/course_reviews.css');
$asset->addJs(SITE_TEMPLATE_PATH . '/js/course_reviews.js');

if(!empty($arResult['ITEMS'])){
?>
<div class="gallery-header reviews-gallery-header">
    <h2 class="course-header">Отзывы участников</h2><span class="paging-buttons"></span>
</div>
<div class="reviews-gallery" style="display: none">
    <?php foreach ($arResult['ITEMS'] as $review): ?>
        <div class="gallery-item review">
            <div class="author-photo"
                 style="background-image: url('<?= $review['PREVIEW_PICTURE']['SRC'] ?>');width:94px;height:94px;"></div>
            <div class="review-title">
                <div class="author"><?= $review['NAME'] ?></div>
                <?php if ($review['EDUCATION_REVIEWS_COURSE_CODE']): ?>
                    <div class="course-title">
                        <a href="<?= $review['DETAIL_PAGE_URL'] ?>"><?= $review['EDUCATION_REVIEWS_COURSE_NAME'] ?></a>
                    </div>
                <?php else: ?>
                    <div class="course-title"><?= $review['EDUCATION_REVIEWS_COURSE_NAME'] ?>
                    </div>
                <?php endif; ?>
                <div class="rating">
                    <?php $iterator = 1 ?>
                    <?php while ($iterator <= $review['EDUCATION_REVIEWS_RATING_VALUE']): ?>
                        <span class="rating-star"></span>
                        <?php $iterator++; ?>
                    <?php endwhile; ?>
                </div>
            </div>
            <div class="review-body">
                <?= $review['PREVIEW_TEXT'] ?>
            </div>
        </div>
    <?php endforeach; ?>

</div>
<script>
    $(document).ready(function () {
        const reviewGallery = new ContinuousGallery('.reviews-gallery', '.reviews-gallery-header .paging-buttons');

        const tId = setTimeout(() => {
            document.querySelector('.reviews-gallery').removeAttribute('style')
        }, 100)
    });
</script>
<?php }?>