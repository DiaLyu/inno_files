<!-- !Модальное окно "написать менеджеру" -->
<div class="modal fade modalSendEmail js-modalSendEmail" id="modalSendEmail" tabindex="-1"
     aria-labelledby="exampleModalLabel" aria-hidden="true" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLabel">Написать письмо менеджеру</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="modalSendEmail__errors js-modalSendEmail__errors"></div>
                <form class="js-modalSendEmail__form">

                    <select name='topic' class="form-select modal-body__list"
                            aria-label="Default select example" required>
                        <option selected value="">Выберите тему обращения:</option>
                        <option value="Проблема с заказом">Проблема с заказом</option>
                        <option value="Консультация по продукции">Консультация по продукции</option>
                        <option value="Другой вопрос">Другой вопрос</option>
                    </select>
					<div class="mb-3">
						<label for="exampleFormControlTextarea1" class="form-label"></label>
						<textarea name='message' class="form-control mt-3" id="exampleFormControlTextarea1"
								  rows="3" placeholder="Введите текст обращения"></textarea>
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
                    <!-- <div class="wrapper-agreement">
                        <div class="input-notice-checkbox">
                            <input type="checkbox" class="select-item personal" style="display: none;">
                            <div class="custom-checkbox unchecked"></div>
                        </div>
                        <div class="m-notice">
                            Соглашаюсь на <a href="/legal/inno_consents.php" target="_blank">обработку персональных данных</a>
                        </div>
                    </div> -->
                </form>
                <div class="modal-footer js-modal-footer__send-mail-manager border-0">
                    <button type="button" class="btn btn-secondary js-modalSendEmail__close-button"
                            data-bs-dismiss="modal">Отменить</button>
                    <button type="button"
                            class="btn btn-primary js-modalSendEmail__send-button">Отправить</button>
                </div>
            </div>

        </div>
    </div>
</div>
