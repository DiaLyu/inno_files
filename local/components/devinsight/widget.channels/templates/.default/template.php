<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
\Bitrix\Main\UI\Extension::load("ui.icons.service");
?>
    <!--Модальное окно-->
    <div class="modal fade" id="modalWidget" tabindex="-1" aria-labelledby="modalWidgetLabel" aria-hidden="true" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title fs-5" id="modalWidgetLabel">Обратная связь</div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="js-modalWidget__errors"></div>
                    <form id="modalWidgetForm" class="js-modalWidget__form">
                        <div class="mb-3">
                            <input type="text" class="form-control" id="widget_lastName" name="lastName" placeholder="Фамилия">
                            <div class="invalid-feedback">
                                Пожалуйста, введите Фамилию.
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" id="widget_firstName" name="firstName" placeholder="Имя">
                            <div class="invalid-feedback">
                                Пожалуйста, введите Имя.
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" id="widget_middleName" name="middleName" placeholder="Отчество">
                            <div class="invalid-feedback">
                                Пожалуйста, введите Отчество.
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="tel" class="form-control" id="widget_phone" name="phone" placeholder="Телефон">
                            <div class="invalid-feedback">
                                Пожалуйста, введите Телефон.
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" id="widget_email" name="email" placeholder="Email">
                            <div class="invalid-feedback">
                                Пожалуйста, введите Email.
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" id="widget_city" name="city" placeholder="Город">
                            <div class="invalid-feedback">
                                Пожалуйста, введите Город.
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" id="widget_clinic" name="clinic" placeholder="Клиника">
                            <div class="invalid-feedback">
                                Пожалуйста, введите Клинику.
                            </div>
                        </div>
                    </form>
                    <div class="d--policy d--privacy d--privacy-row">
                        <p>Нажимая «Отправить», вы соглашаетесь с <a href="/legal/inno_privacy_policy.pdf" target="_blank">Политикой конфиденциальности</a>.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary js-modalWidgetForm__close-button" data-bs-dismiss="modal">Отменить</button>
                    <button type="button" class="btn btn-primary js-modalWidgetForm__send-button">Отправить</button>
                </div>
            </div>
        </div>
    </div>

    <!--Спасибо за внимание-->
    <div class="modal fade" id="modalSuccess" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Сообщение</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Спасибо за Ваше обращение!
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary js-modalWidgetForm__close-button" data-bs-dismiss="modal">Закрыть</button>
                </div>
            </div>
        </div>
    </div>
    <!--КОНЕЦ — Спасибо за внимание-->

    <div class="widget-shadow-wrapper"></div>
    <div class="widget-wrapper">
        <div class="widget-items-wrapper">
            <div
                class="ui-icon ui-icon-service-telegram widget-item"
                onclick="window.open('https://t.me/innoimplantru?direct', '_blank')"
            ><i></i></div>
            <div
                class="ui-icon ui-icon-service-max widget-item"
                onclick="window.open('https://max.ru/id7725806930_biz', '_blank')"
            ><i></i></div>
            <div
                class="ui-icon ui-icon-service-vk widget-item"
                onclick="window.open('https://vk.me/club135738406', '_blank')"
            ><i></i></div>
            <div class="ui-icon ui-icon-service-webform widget-item" data-bs-toggle="modal" data-bs-target="#modalWidget"><i></i></div>
        </div>
        <div class="widget-close-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 29 29">
                <path fill="#FFF" fill-rule="evenodd" d="M18.866 14.45l9.58-9.582L24.03.448l-9.587 9.58L4.873.447.455 4.866l9.575 9.587-9.583 9.57 4.418 4.42 9.58-9.577 9.58 9.58 4.42-4.42"></path>
            </svg>
        </div>
        <div class="widget-chat-item" id="widget-shake-anim">
            <svg width="28" height="29" xmlns="http://www.w3.org/2000/svg">
                <path class="b24-crm-button-chat-icon" d="M25.99 7.744a2 2 0 012 2v11.49a2 2 0 01-2 2h-1.044v5.162l-4.752-5.163h-7.503a2 2 0 01-2-2v-1.872h10.073a3 3 0 003-3V7.744zM19.381 0a2 2 0 012 2v12.78a2 2 0 01-2 2h-8.69l-5.94 6.453V16.78H2a2 2 0 01-2-2V2a2 2 0 012-2h17.382z" fill=" #FFFFFF" fill-rule="evenodd"></path>
            </svg>
        </div>
    </div>
<?php ?>