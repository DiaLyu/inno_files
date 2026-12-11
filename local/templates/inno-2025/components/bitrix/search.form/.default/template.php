<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);?>
<div class="search--mobile-btn"><svg width="20" height="20" class="lupa"><use xlink:href="#lupa" x="0" y="0" /></svg></div>
<div class="search--box">
    <form action="/search/" class="search--form">
        <svg width="20" height="20" class="lupa"><use xlink:href="#lupa" x="0" y="0" /></svg>
        <input type="text" class="input input-text input-search catalog--search-input" name="q" placeholder="Поиск по товарам" <?=$_REQUEST['q'] ? 'value="' . $_REQUEST['q'] . '"' : ''?>>
        <?/*?>
        <div class="js--search-button svg--fill"><svg width="16" height="16"><use xlink:href="#search--but" x="0" y="0" /></svg></div>
        <?*/?>
        <div class="clear--icon">
            <svg width="14" height="14"><use xlink:href="#clear" x="0" y="0"></use></svg>
        </div>
        <button class="js--search btn--main" type="submit">Искать</button>
    </form>
    <div class="search--close-icon">
        <svg width="14" height="14"><use xlink:href="#clear" x="0" y="0"></use></svg>
    </div>
    <div class="js--search-result scroll--y">
        <div class="live-search"></div>
    </div>
</div>

