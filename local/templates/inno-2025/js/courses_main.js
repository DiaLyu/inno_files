
jQuery.fn.courseOrderWindow = function (parameters) {
    if (this.length === 0) {
        return;
    }

    let items = [];
    for (let i = 0; i < this.length; i++) {
        items.push(new CourseOrderWindow(this[i], parameters));
    }
    return items;
}

function CourseOrderWindow(el) {
    const _this = this;

    this._windowId = 'course-order';
    this._popupManager = new ModalWindowManager();

    this._el = $(el);

    this._courseId = this._el.attr('course-id');
    this._courseName = this._el.attr('course-name');
    this._courseDate = this._el.attr('course-date-time');
    this._courseDisplayDate = this._el.attr('course-display-date-time');

    this._el.click(function() {
        _this._popupManager
            .RenderWindow({ width: 460, id: _this._windowId, class: 'course-order-form'});
        _this.RenderContent();
    });

    this.RenderContent = function() {
        _this._popupManager.SetHeader("Запись на курс");

        let content = '<div class="text">' + _this._courseName;
        if(_this._courseDisplayDate) {
            content += '<div class="date-time">' +  _this._courseDisplayDate + '</div>';
        }
        content += '</div>';

        _this._popupManager.SetContent(
            content +
                '<div class="text"">Обратите Внимание! При покупке нескольких мест на курс в момент оформления заказа необходимо вписать ФИО и телефон всех участников в поле "Комментарий"</div>' 
        );

        _this._popupManager.SetPostContent('<div class="buttons"><button class="rounded-button transparent-bordered-button cancel-button">Хорошо</button></div> ')

        _this._header = _this._popupManager.GetWindow().find('.popup-header');
        _this._content = _this._popupManager.GetWindow().find('.content');
        $('<div class="shade"><div><img src="/local/templates/inno-2025/images/tick-circle.svg" /></div><div class="title">Успешно</div><div class="ok-message">В ближайшее время с вами свяжется менеджер </div><div class="white-close-button"></div></div>').insertAfter(_this._content);
        _this._postContent = _this._popupManager.GetWindow().find('.post-content');

        _this._shade = _this._popupManager.GetWindow().find('.shade');

        _this._window = _this._popupManager.GetWindow();
        _this._popupManager.GetWindow().find('.cancel-button').click(function() { _this._popupManager.Close(); });
        _this._popupManager.GetWindow().find('.white-close-button').click(function() { _this._popupManager.Close(); });

        setTimeout(function() {
            const w = _this._popupManager.GetWindow();
            w.addClass('open');
        }, 10);
    }
}

/// Попап после добавления курса в корзину по кнопке «Купить»: остаёмся на странице,
// чтобы можно было добавить и другие курсы, а оформить заказ — по кнопке в попапе.
function CourseBuyNoticeWindow(courseName, courseDisplayDate) {
    const _this = this;

    this._popupManager = new ModalWindowManager();
    this._checkoutUrl = window.INNO_USER_AUTHORIZED ? '/personal/cart/' : '/education/order/';

    this.Show = function () {
        _this._popupManager.RenderWindow({width: 460, id: 'course-buy-notice', class: 'course-order-form'});
        _this.RenderContent();
    }

    this.RenderContent = function () {
        _this._popupManager.SetHeader("Курс добавлен в корзину");

        let content = '<div class="text">' + $('<div>').text(courseName || '').html();
        if (courseDisplayDate) {
            content += '<div class="date-time">' + $('<div>').text(courseDisplayDate).html() + '</div>';
        }
        content += '</div>';

        _this._popupManager.SetContent(
            content +
            '<div class="text">Обратите Внимание! При покупке нескольких мест на курс в момент оформления заказа необходимо вписать ФИО и телефон всех участников в поле "Комментарий"</div>'
        );

        _this._popupManager.SetPostContent('<div class="buttons"><button class="rounded-button transparent-bordered-button cancel-button">Хорошо</button><a class="rounded-button green-button checkout-button" href="' + _this._checkoutUrl + '"><span>Оформить заказ</span></a></div>');

        const w = _this._popupManager.GetWindow();
        w.find('.cancel-button').click(function () {
            _this._popupManager.Close();
        });

        setTimeout(function () {
            w.addClass('open');
        }, 10);
    }
}

// Покупка курса: добавляем курс в общую корзину (ту же, что и у товаров) и показываем
// попап с напоминанием про участников. Повторное «Купить» на том же курсе увеличивает
// количество мест, на другом — добавляет ещё одну позицию.
$(document).on('click', '.course-buy-button', function (event) {
    event.preventDefault();

    const $button = $(this);
    if ($button.hasClass('--disabled')) {
        return;
    }

    const courseId = $button.attr('course-id');
    if (!courseId) {
        return;
    }

    $button.addClass('--disabled');

    $.post('/local/api/basket/add/', {
        sessid: BX.bitrix_sessid(),
        id: courseId,
        quantity: 1
    }).done(function () {
        new CourseBuyNoticeWindow($button.attr('course-name'), $button.attr('course-display-date-time')).Show();
    }).fail(function () {
        alert('Не удалось добавить курс в корзину. Попробуйте ещё раз.');
    }).always(function () {
        $button.removeClass('--disabled');
    });
});