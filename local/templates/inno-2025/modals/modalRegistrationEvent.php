<?php
    // Собираем текст с описанием для письма клиенту
    $description = '';
    for($i = 1;$i <= 10;$i++){
        if(!empty($arEvent['~PROPERTY_DETAIL_BLOCK'.$i.'_TEXT_VALUE']['TEXT'])){
            $description .= $arEvent['PROPERTY_DETAIL_BLOCK'.$i.'_TITLE_VALUE']['TEXT']
                ? "<b>" . $arEvent['PROPERTY_DETAIL_BLOCK'.$i.'_TITLE_VALUE']['TEXT'] . "</b></br>"
                : "&nbsp;";
            $description .= $arEvent['~PROPERTY_DETAIL_BLOCK'.$i.'_TEXT_VALUE']['TEXT'] . "</br></br>";
        }
    }

    //Собираем спикеров
    $speakers = '';
    $speakers .= $arEvent['PROPERTY_DETAIL_SPEAKER_NAME_VALUE'];
    $speakers .= $arEvent['PROPERTY_DETAIL_SPEAKER2_NAME_VALUE']
        ? ', ' . $arEvent['PROPERTY_DETAIL_SPEAKER2_NAME_VALUE']
        : '';
?>
<div class="modal fade modalRegistrationEvent" id="modalRegistrationEvent" tabindex="-1" aria-labelledby="modalRegistrationEventLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="modalRegistrationEventLabel">Регистрация на мероприятие</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="js-modalRegistrationEvent__errors"></div>
                <form id="modalRegistrationEventForm" class="js-modalRegistrationEvent__form">
                    <input name="date" value="<?=$arEvent['PROPERTY_DETAIL_TOP_DATE_VALUE']?>" hidden />
                    <input name="date_list" value="<?=$arEvent['PROPERTY_DESKTOP_LIST_DATE_VALUE']?>" hidden />
                    <input name="address" value="<?=$arEvent['~PROPERTY_DETAIL_TOP_PLACE_VALUE']['TEXT']?>" hidden />
                    <input name="link" value="<?=$_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI']?>" hidden />
                    <input name="event" value="<?=$arEvent['~PROPERTY_DETAIL_TOP_NAME_VALUE']['TEXT']?>" hidden />
                    <input name="description" value="<?=$description?>" hidden />
                    <input name="speakers" value="<?=$speakers?>" hidden />
                    <div class="mb-3">
                        <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Фамилия">
                        <div class="invalid-feedback">
                            Пожалуйста, введите Фамилию.
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="text" class="form-control" id="firstName" name="firstName" placeholder="Имя">
                        <div class="invalid-feedback">
                            Пожалуйста, введите Имя.
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="text" class="form-control" id="middleName" name="middleName" placeholder="Отчество">
                        <div class="invalid-feedback">
                            Пожалуйста, введите Отчество.
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="Телефон">
                        <div class="invalid-feedback">
                            Пожалуйста, введите Телефон.
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" id="email" name="email" placeholder="Email">
                        <div class="invalid-feedback">
                            Пожалуйста, введите Email.
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="text" class="form-control" id="city" name="city" placeholder="Город">
                        <div class="invalid-feedback">
                            Пожалуйста, введите Город.
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="text" class="form-control" id="clinic" name="clinic" placeholder="Клиника">
                        <div class="invalid-feedback">
                            Пожалуйста, введите Клинику.
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary js-modalRegistrationEventForm__close-button" data-bs-dismiss="modal">Отменить</button>
                <button type="button" class="btn btn-primary js-modalRegistrationEventForm__send-button">Зарегистрироваться</button>
            </div>
        </div>
    </div>
</div>
<script>
    // Валидация на заполненность при событии blur
    $(document).ready(function() {
        $('#modalRegistrationEventForm input').blur(function() {
            if ($(this).val() === '') {
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        //Пользователь не сможет отправить форму, если есть невалидные поля
        $('#modalRegistrationEventForm').submit(function(event) {
            if ($('#modalRegistrationEventForm')[0].checkValidity() === false) {
                event.preventDefault();
                event.stopPropagation();
            }
            $('#modalRegistrationEventForm').addClass('was-validated');
        });
    });
</script>