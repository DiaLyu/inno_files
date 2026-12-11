<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die(); ?>

<link href="/local/templates/inno-2025/css/breadcrumbs.css" rel="stylesheet" />

<div class="breadcrumbs">
    <?php foreach($arParams['path'] as $key => $value): ?>
        <a href="<?php echo($value); ?>"><?php echo($key); ?></a>
    <?php endforeach; ?>
</div>
