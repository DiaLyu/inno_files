<?php
$asset = \Bitrix\Main\Page\Asset::getInstance();
$asset->addCss(SITE_TEMPLATE_PATH . '/css/mainPageNews.css');
?>
<div class="news">
	<div class="container">
		<?if(count($arResult) > 0):?>
		<?$counter = 0;?>
		<div class="news-grid">	
			<?foreach($arResult as $item):?>

			<a href="<?=$item['DETAIL_PAGE_URL']?>" class="news-block <? echo(($counter % 4 == 0 || $counter % 4 == 3) ? 'even' : 'odd') ?> <? echo($counter > 1 ? 'hidden' : '') ?> <? echo($counter > 1 ? 'mobile-hidden' : '') ?>">
				<div class="news-block-inner">
					<div class="news-text-column">
						<div class="n-title"><?=$item['NAME']?></div>
						<div class="n-description"><?=$item['~PROPERTY_LIST_TEXT_DESKTOP_VALUE']['TEXT']?></div>
						
						<div class="date-and-link">
							<div class="date"><?=$item['PROPERTY_SUBLABEL_VALUE']?></div>
							<?if($item['PROPERTY_DESKTOP_FLAG_HIDE_DETAIL_VALUE'] != 'Да'):?>
							<div class="link"><span></span></div>
							<?endif;?>
						</div>						
					</div>
					
					<?$imgSrc = !empty($item['PREVIEW_PICTURE']) ? (CFile::GetPath($item['PREVIEW_PICTURE'])) : ('/inno-verstka-site/src/img/news-img_1.png');?>
					<div class="news-image-column" style="background-image: url('<?=$imgSrc?>')"></div>
				</div>
			</a>

			<?$counter++;?>
			<?endforeach;?>
		</div>
		<?endif;?>
		<?if(count($arResult) > 4):?>
			<a href="/news/" class="news-show-more">Все новости</a>
		<?endif;?>
	</div>
</div>

<?php
$asset->addJs(SITE_TEMPLATE_PATH . '/js/mainPageNews.js');
?>
