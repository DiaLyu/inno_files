<div class="d--form scroll--y do--one_click">
    <div class="d--logo"></div>
    <div class="d--title">Купить <span class="colored">в 1 клик</span></div>
    <div class="d--product">
        <div class="d--product-image"><img src="" /></div>
        <div class="d--product-box" data-type="block">
            <div class="d--product-category"></div>
            <div class="d--product-name"></div>
            <div class="d--product-price"></div>
        </div>
    </div>
    <form enctype="application/x-www-form-urlencoded" action="/ajax/message/send/" method="post" novalidate="novalidate">
        <input type="hidden" name="TYPE" value="CHEAPER" />
        <input type="hidden" name="PRODUCT_LINK" value="" />
        <input type="hidden" name="PRODUCT_ID" value="" />
        <input type="hidden" name="PRODUCT_NAME" value="" />
        <div class="d--row input-row d--NAME">
            <input type="text" name="NAME" value="" class="d--input d--required d--NAME" placeholder="Ваше имя" autocomplete="off" />
        </div>
        <div class="d--row input-row d--MAIL">
            <input type="text" name="MAIL" value="" class="d--input d--required d--MAIL" placeholder="Ваша почта" autocomplete="off" />
        </div>
        <div class="d--row input-row d--PHONE">
            <input type="text" name="PHONE" value="" class="d--input d--required d--PHONE" placeholder="+7 (999) 999-99-99" autocomplete="off" />
        </div>
        <div class="d--btns">
            <div class="d--submit d--but button button--main js--one-click" disabled="">Купить в 1 клик</div>
        </div>
    </form>
    <div class="wrapper-agreement">
        <div class="input-notice-checkbox">
            <input type="checkbox" class="select-item policy" checked="" style="display: none;">
            <div class="custom-checkbox checked"></div>
        </div>
        <div class="m-notice">
            <?require ($_SERVER['DOCUMENT_ROOT'] . '/includes/license_form.php');?>
        </div>
    </div>
    <div class="wrapper-agreement">
        <div class="input-notice-checkbox">
            <input type="checkbox" class="select-item personal" checked="" style="display: none;">
            <div class="custom-checkbox checked"></div>
        </div>
        <div class="m-notice">
            Соглашаюсь на <a href="/legal/inno_consents.pdf" target="_blank">обработку персональных данных</a>
        </div>
    </div>
</div>