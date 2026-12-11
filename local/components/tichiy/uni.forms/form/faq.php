<div class="d--form scroll--y do--faq">
    <div class="d--logo"></div>
    <div class="d--title">Задать вопрос</div>
    <form enctype="application/x-www-form-urlencoded" action="/ajax/message/send/" method="post" novalidate="novalidate">
        <div class="d--row input-row d--NAME">
            <input type="text" name="NAME" value="" class="d--input d--required d--NAME" placeholder="Имя" autocomplete="off" />
        </div>
        <div class="d--row input-row d--MAIL">
            <input type="text" name="MAIL" value="" class="d--input d--required d--MAIL" placeholder="E-mail" autocomplete="off" />
        </div>
        <div class="d--row d--MESSAGE">
            <textarea class="d--input d--MESSAGE d--required" name="MESSAGE" placeholder="Вопрос"></textarea>
        </div>
        <div class="wrapper-agreement">
            <div class="input-notice-checkbox">
                <input type="checkbox" class="select-item policy" style="display: none;">
                <div class="custom-checkbox unchecked"></div>
            </div>
            <div class="m-notice">
                <?require ($_SERVER['DOCUMENT_ROOT'] . '/includes/license_form.php');?>
            </div>
        </div>
        <div class="btn--main js--faq-add d--submit" disabled="">Отправить вопрос</div>
    </form>
</div>