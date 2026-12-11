<div class="d--form scroll--y do--vakancy">
    <div class="d--logo"></div>
    <div class="d--title">Откликнуться на вакансию</div>
    <form enctype="application/x-www-form-urlencoded" action="/ajax/message/send/" method="post" novalidate="novalidate">
        <div class="d--row input-row d--NAME">
            <input type="text" name="NAME" value="" class="d--input d--required d--NAME" placeholder="Имя" autocomplete="off" />
        </div>
        <div class="d--row input-row d--MAIL">
            <input type="text" name="MAIL" value="" class="d--input d--required d--MAIL" placeholder="E-mail" autocomplete="off" />
        </div>
        <div class="d--row input-row d--EMAIL">
            <input type="text" name="EMAIL" value="" class="d--input d--required d--EMAIL" placeholder="E-mail" autocomplete="off" />
        </div>
        <div class="d--row d--PHOTO">
            <div class="review--popup-box">
                <div class="input__wrapper">
                    <input name="file" type="file" id="image-upload-rev" class="input input__file" accept=".pdf, .doc, .docx, .txt. .rtf"<?/*?> multiple=""<?*/?>>
                    <label for="image-upload-rev" class="input__file-button">
                        <span class="input__file-icon-wrapper"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.66667 8.00114H10.6667L8 10.6678L5.33333 8.00114H7.33333V5.33447H8.66667V8.00114ZM10 2.66781H3.33333V13.3345H12.6667V5.33447H10V2.66781ZM2 1.99567C2 1.63051 2.29833 1.33447 2.66567 1.33447H10.6667L13.9998 4.66781L14 13.9961C14 14.3671 13.7034 14.6678 13.3377 14.6678H2.66227C2.29651 14.6678 2 14.3643 2 14.0066V1.99567Z" fill="#006566"/></svg></span>
                        <span class="input__file-button-text">Загрузить резюме</span>
                        <span class="field__file-fake"></span>
                    </label>
                </div>
            </div>
            <div class="input__file-error"></div>
            <div class="d--file-exts">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.00065 14.6666C4.31875 14.6666 1.33398 11.6818 1.33398 7.99992C1.33398 4.31802 4.31875 1.33325 8.00065 1.33325C11.6825 1.33325 14.6673 4.31802 14.6673 7.99992C14.6673 11.6818 11.6825 14.6666 8.00065 14.6666ZM8.00065 13.3333C10.9462 13.3333 13.334 10.9455 13.334 7.99992C13.334 5.0544 10.9462 2.66659 8.00065 2.66659C5.05513 2.66659 2.66732 5.0544 2.66732 7.99992C2.66732 10.9455 5.05513 13.3333 8.00065 13.3333ZM7.33398 4.66659H8.66732V5.99992H7.33398V4.66659ZM7.33398 7.33325H8.66732V11.3333H7.33398V7.33325Z" fill="#049A9B"/>
                </svg>
                <span>Доступные типы файлов: .pdf, .doc, .docx, .txt. .rtf</span>
            </div>
            <div id="gallery"></div>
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
        <div class="btn--main js--vakancy-add d--submit" disabled="">Отправить отклик</div>
        <?
        if($GLOBALS['VAKANCY_DETAIL'] == 'Y'){
            ?><div class="form-email">
                <img src="/local/templates/inno-2025/images/svg/icon-email.svg" alt="email" width="20" height="20">
                <div>
                    <div class="form--email-bold">Или можно написать о себе на почту</div>
                    <p>
                        По адресу
                        <a href="mailto:jobs@inno-implant.ru">jobs@inno-implant.ru</a>
                    </p>
                </div>
            </div><?
        }
        ?>
    </form>
</div>