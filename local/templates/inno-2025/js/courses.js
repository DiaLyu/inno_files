jQuery.fn.transparentTextCarousel = function (parameters) {
    if (this.length === 0) {
        return;
    }

    let items = [];
    for (let i = 0; i < this.length; i++) {
        items.push(new TransparentTextCarousel(this[i], parameters));
    }
    return items;
}

function TransparentTextCarousel(el, parameters) {
    const _this = this;
    this._container = $(el);
    this._frameHeight = 67;

    this.Render = function () {
        this._inner = $('<div class="transparent-text-carousel"></div>');
        this._inner.css('height', (_this._frameHeight * 3) + "px");
        this._container.html(this._inner);
    }

    this._initiated = false;
    this.Change = function () {
        const index = _this._currentIndex ? _this._currentIndex : 0;
        const next2 = parameters.items[(index + 2) % parameters.items.length];

        if (_this._initiated !== true) {
            const prev1Index = (index - 2) % parameters.items.length;
            const prev2Index = (index - 1) % parameters.items.length;
            const prev1 = parameters.items[prev1Index < 0 ? parameters.items.length + prev1Index : prev1Index];
            const prev2 = parameters.items[prev2Index < 0 ? parameters.items.length + prev2Index : prev2Index];
            const current = parameters.items[index % parameters.items.length];
            const next = parameters.items[(index + 1) % parameters.items.length];

            _this._inner.html('<div class="prev1"></div><div class="prev2"></div><div class="current"></div><div class="next1"></div><div class="next2"></div>');
            _this._inner.children('div').css('height', _this._frameHeight + "px");

            _this._inner.find('.prev1').html(prev1).css('top', '-' + _this._frameHeight + 'px');
            _this._inner.find('.prev2').html(prev2).css('top', '0');
            _this._inner.find('.current').html(current).css('left', '10px').css('top', (_this._frameHeight) + 'px');
            _this._inner.find('.next1').html(next).css('top', (_this._frameHeight * 2) + 'px');
            _this._inner.find('.next2').html(next2).css('top', (_this._frameHeight * 3) + 'px');

            _this._initiated = true;
        } else {
            _this._inner.find('.prev1').remove();
            _this._inner.find('.prev2').css('top', '-' + _this._frameHeight + 'px').removeClass('prev2').addClass('prev1');
            _this._inner.find('.current').css('top', '0').css('left', '0').removeClass('current').addClass('prev2');
            _this._inner.find('.next1').css('top', (_this._frameHeight) + 'px').css('left', '10px').removeClass('next1').addClass('current');
            _this._inner.find('.next2').css('top', (_this._frameHeight * 2) + 'px').removeClass('next2').addClass('next1');

            _this._inner.append('<div class="next2"></div>');
            _this._inner.find('.next2').html(next2).css('top', (_this._frameHeight * 3) + 'px');
        }

        _this._currentIndex = index + 1;
        if (_this._currentIndex >= parameters.items.length) {
            _this._currentIndex = 0;
        }
    }

    this.Render();
    this.Change();

    setInterval(_this.Change, parameters.interval ? parameters.interval : 1000);
}

jQuery.fn.coursesCalendar = function (parameters) {
    if (this.length === 0) {
        return;
    }

    let items = [];
    for (let i = 0; i < this.length; i++) {
        items.push(new CoursesCalendar(this[i], parameters));
    }
    return items;
}

function CoursesCalendar(el, parameters) {
    const _this = this;

    this._container = $(el);
    this._monthDescriptions = parameters.monthes;

    this._weekDays = {
        "1": "пн",
        "2": "вт",
        "3": "ср",
        "4": "чт",
        "5": "пт",
        "6": "сб",
        "7": "вс",
    }

    this._monthDict = {
        "1": "Январь",
        "2": "Февраль",
        "3": "Март",
        "4": "Апрель",
        "5": "Май",
        "6": "Июнь",
        "7": "Июль",
        "8": "Август",
        "9": "Сентябрь",
        "10": "Октябрь",
        "11": "Ноябрь",
        "12": "Декабрь",
    }

    this._modeSwitchWidth = 818;

    this.Render = function () {
        _this._outer = $('<div class="inno-calendar-outer"></div>');
        _this._inner = $('<div class="inno-calendar"></div>');
        _this._monthes = [];
        _this._items = [];

        for (let i = 0; i < _this._monthDescriptions.length; i++) {
            const monthContainer = $('<div class="month"></div>');
            const mDesc = _this._monthDescriptions[i];

            let courses = {};
            if (mDesc.courses && mDesc.courses.length > 0) {
                for (let c = 0; c < mDesc.courses.length; c++) {
                    courses[mDesc.courses[c].day] = mDesc.courses[c].count;
                }
            }

            const monthName = $('<div class="month-name"></div>');
            monthName.html(this._monthDict[mDesc.monthNum]);
            monthContainer.append(monthName);

            for (let d in _this._weekDays) {
                const dayContainer = $('<div class="week-day"></div>');
                dayContainer.html(_this._weekDays[d]);
                monthContainer.append(dayContainer);
            }

            for (let d = 1; d <= mDesc.daysCount; d++) {
                const day = d;
                const dayContainer = $('<div class="day"></div>');
                dayContainer.html(day);
                if (courses[day] && courses[day] > 0) {
                    dayContainer.addClass('active');
                    dayContainer.attr('courses-count', courses[day]);
                    dayContainer.click(function () {
                        _this.DayClick(this, mDesc.year, mDesc.monthNum, day);
                    });

                    dayContainer.addClass('tooltip-container');
                    const toolTip = $('<span class="tooltip-item tooltip-green"></span>');
                    toolTip.append(parameters && parameters.toolTipTextFormatter ? parameters.toolTipTextFormatter(courses[day]) : courses[day].toString());
                    dayContainer.append(toolTip);
                }

                if (day === 1 && mDesc.startWeekDay && mDesc.startWeekDay > 1 && mDesc.startWeekDay <= 7) {
                    dayContainer.addClass('first-day-' + mDesc.startWeekDay);
                }


                const weekDay = $('<div class="day-wd"></div>');
                weekDay.html(_this._weekDays[((mDesc.startWeekDay - 1) + (d - 1)) % 7 + 1]);
                dayContainer.append(weekDay);

                monthContainer.append(dayContainer);
            }

            _this._monthes.push({Month: monthContainer[0], Name: monthName[0]});
            _this._inner.append(monthContainer);
            _this._items.push(monthContainer[0]);
        }

        _this._outer.html(_this._inner);
        _this._container.html(_this._outer);

        const arrowContainer = $(parameters.buttonsContainer);
        const rightArrowHtml = "<span class='arrow-right'><span><svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40' fill='none'><path d='M26.1773 21.0101C26.7352 20.4521 26.7351 19.5475 26.1772 18.9897L18.1793 10.9931C17.6214 10.4353 16.717 10.4354 16.1591 10.9932L15.8227 11.3297C15.2648 11.8876 15.2648 12.7921 15.8227 13.35L21.4682 18.9956C22.0264 19.5538 22.0261 20.4589 21.4675 21.0166L15.8242 26.6513C15.2656 27.2091 15.2652 28.1142 15.8234 28.6724L16.159 29.008C16.7169 29.5659 17.6214 29.5659 18.1793 29.008L26.1773 21.0101Z' fill='#6E6E6E'/></svg></span></span>";
        const leftArrowHtml = "<span class='arrow-left'><span><svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40' fill='none'><path d='M14.2823 18.9809C13.7265 19.5467 13.7265 20.4534 14.2823 21.0193L22.0813 28.9601C22.6514 29.5406 23.5867 29.5406 24.1568 28.9601L24.4326 28.6793C24.9884 28.1134 24.9884 27.2067 24.4326 26.6409L18.9049 21.0126C18.3491 20.4468 18.3491 19.54 18.9049 18.9742L24.4298 13.3488C24.9866 12.7819 24.9853 11.8729 24.4269 11.3075L24.1568 11.0341C23.5862 10.4564 22.6532 10.4577 22.0842 11.037L14.2823 18.9809Z' fill='#6E6E6E'/></svg></span></span>"

        arrowContainer.append(leftArrowHtml + rightArrowHtml);

        _this._nextSlidePutton = arrowContainer.find('.arrow-right');
        _this._prevSlidePutton = arrowContainer.find('.arrow-left');

        this._nextSlidePutton.click(_this.SlideNext);
        this._prevSlidePutton.click(_this.SlidePrev);

        _this.Check();
    }

    this.ClearSelection = function () {
        _this._container.find('.inno-calendar .day').removeClass('selected');
    }

    this.DayClick = function (el, year, monthIndex, day) {
        _this.ClearSelection();
        $(el).addClass('selected');
        if (parameters.onSelect) {
            parameters.onSelect(new Date(year, monthIndex - 1, day));
        }
    }

    this.CheckButtonAvailability = function () {
        setTimeout(function () {
            if (_this.IsLeftBorder()) {
                _this._prevSlidePutton.addClass('disable');
            } else {
                _this._prevSlidePutton.removeClass('disable');
            }

            if (_this.IsRightBorder()) {
                _this._nextSlidePutton.addClass('disable');
            } else {
                _this._nextSlidePutton.removeClass('disable');
            }
        }, 500);
    }

    this.SlideNext = function () {
        if (_this.IsRightBorder()) {
            return;
        }
        let position = _this._inner[0].offsetLeft;
        position = -position;
        const outerSize = _this._outer[0].clientWidth;
        const innerSize = _this._inner[0].scrollWidth;
        const rightBorder = position + outerSize;

        let offset = 0;

        if (rightBorder >= innerSize) {
            offset = innerSize - outerSize;
        } else {
            offset = rightBorder;

            for (let i = _this._items.length - 1; i >= 0; i--) {
                const itemRightPosition = _this._items[i].offsetLeft + _this._items[i].clientWidth;
                const fullyInArea = itemRightPosition <= rightBorder && _this._items[i].offsetLeft >= position;

                if (fullyInArea || _this._items[i].offsetLeft <= position) {
                    if (i < _this._items.length - 1) {
                        offset = _this._items[i + 1].offsetLeft;
                    } else {
                        offset = innerSize - outerSize;
                    }

                    break;
                }

                if (_this._items[i].offsetLeft < rightBorder && _this._items[i].offsetLeft > position) {
                    offset = _this._items[i].offsetLeft;
                    break;
                }
            }

            if (offset + outerSize >= innerSize) {
                offset = innerSize - outerSize;
            }
        }

        _this._inner.css('left', (-offset) + 'px');
        _this.Check();
    }

    this.SlidePrev = function () {
        if (_this.IsLeftBorder()) {
            return;
        }
        let position = _this._inner[0].offsetLeft;
        position = -position;

        const outerSize = _this._outer[0].clientWidth;
        const rightBorder = position + outerSize;

        let offset = 0;

        if (position <= 0) {
            offset = 0;
        } else {
            offset = position - outerSize;
            for (let i = 0; i < _this._items.length; i++) {
                const itemRightPosition = _this._items[i].offsetLeft + _this._items[i].clientWidth;
                const fullyInArea = itemRightPosition <= rightBorder && _this._items[i].offsetLeft >= position;

                let lastImage = null;
                if (fullyInArea || itemRightPosition >= rightBorder) {
                    if (i > 0) {
                        lastImage = i - 1;
                    } else {
                        offset = 0;
                        break;
                    }
                } else {
                    if (itemRightPosition > position && itemRightPosition < rightBorder) {
                        lastImage = i;
                    }
                }

                if (lastImage !== null) {
                    offset = _this._items[lastImage].offsetLeft;
                    for (let j = lastImage - 1; j >= 0; j--) {
                        if (_this._items[lastImage].offsetLeft + _this._items[lastImage].clientWidth > _this._items[j].offsetLeft + outerSize) {
                            break;
                        }
                        offset = _this._items[j].offsetLeft;
                    }
                    break;
                }
            }

            if (offset <= 0) {
                offset = 0;
            }
        }

        _this._inner.css('left', (-offset) + 'px');
        _this.Check();
    }

    this.Check = function () {
        setTimeout(function () {
            if (_this.IsLeftBorder()) {
                _this._prevSlidePutton.addClass('disable');
            } else {
                _this._prevSlidePutton.removeClass('disable');
            }

            if (_this.IsRightBorder()) {
                _this._nextSlidePutton.addClass('disable');
            } else {
                _this._nextSlidePutton.removeClass('disable');
            }
        }, 500);
    }

    this.IsLeftBorder = function () {
        return _this._inner[0].offsetLeft >= 0;
    }

    this.IsRightBorder = function () {
        return (-_this._inner[0].offsetLeft) >= _this._inner[0].scrollWidth - _this._outer[0].clientWidth;
    }


    _this.Render();

    _this._startScroll = false;
    _this._startScrollPosition = null;
    _this._startScrollOffset = null;

    _this.IsMobileResolution = function () {
        return window.innerWidth <= 818;
    }

    _this.StartScroll = function (position) {
        if (!_this.IsMobileResolution()) {
            _this._outer.scrollLeft(0);
            _this._startScroll = true;
            _this._startScrollPosition = position;
            _this._startScrollOffset = _this._inner[0].offsetLeft;
        } else {
            _this._startScroll = false;
            _this._inner.css({left: '0px'});
        }
    }

    _this.Scroll = function (currentPosition) {
        if (!_this._startScroll) {
            return;
        }
        const distance = _this._startScrollPosition - currentPosition;
        let newPosition = _this._startScrollOffset - distance;
        if (newPosition > 0) {
            newPosition = 0;
        }
        const outerSize = _this._outer[0].clientWidth;
        const innerSize = _this._inner[0].scrollWidth;
        if (-newPosition + outerSize >= innerSize) {
            newPosition = -innerSize + outerSize;
        }
        _this._inner.css({transitionDuration: '0s', left: newPosition + 'px'});
        setTimeout(function () {
            _this._inner.css({transitionDuration: '500ms'});
        }, 1);
        _this.CheckHeader();
    }

    _this.StopScroll = function () {
        _this._startScroll = false;
        _this.Check();
    }

    _this._outer.mousedown(function (event) {
        if (event.which === 1) {
            _this.StartScroll(event.clientX);
        }
    });
    $(document).mousemove(function (event) {
        _this.Scroll(event.clientX);
    });
    $(document).mouseup(function (event) {
        if (event.which === 1) {
            _this.StopScroll();
        }
    });


    this._outer[0].addEventListener('touchstart', function (event) {
        _this.StartScroll(event.changedTouches[0].screenX);
    }, false);
    this._outer[0].addEventListener('touchmove', function (event) {
        _this.Scroll(event.changedTouches[0].screenX);
    }, false);
    this._outer[0].addEventListener('touchend', function (event) {
        _this.StopScroll();
    }, false);

    _this.CheckHeader = function () {
        const scrollPosition = _this.IsMobileResolution() ? _this._outer.scrollLeft() : -_this._inner[0].offsetLeft;
        const rightPosition = scrollPosition + _this._outer[0].clientWidth;
        for (let i = 0; i < _this._monthes.length; i++) {
            const m = _this._monthes[i].Month;
            const right = m.offsetLeft + m.clientWidth;
            if (right <= scrollPosition) {
                continue;
            }
            const left = m.offsetLeft;
            if (left > rightPosition) {
                continue;
            }

            const mn = _this._monthes[i].Name;
            let targetLeft = 0;
            if (scrollPosition > left) {
                const maxPosition = m.clientWidth - mn.clientWidth;
                targetLeft = scrollPosition - left;
                if (targetLeft > maxPosition) {
                    targetLeft = maxPosition;
                }
            }

            mn.style.left = targetLeft + "px";
        }
    }
}


jQuery.fn.multiComboBox = function (parameters) {
    if (this.length === 0) {
        return;
    }

    let items = [];
    for (let i = 0; i < this.length; i++) {
        items.push(new MultiComboBox(this[i], parameters));
    }
    return items;
}

function MultiComboBox(el, parameters) {
    const _this = this;

    this._el = $(el);

    this._minHeight = parseFloat(this._el.attr('min-item-height'));
    this._name = this._el.attr('name');
    this._alignItems = this._el.attr('align-items');
    this._items = [];

    const lis = this._el.children('li');
    for (let i = 0; i < lis.length; i++) {
        this._items.push({
            key: $(lis[i]).attr('key') ? $(lis[i]).attr('key') : i,
            title: $(lis[i]).html()
        });
    }

    this._allItemElements = {};

    this.Render = function () {
        _this._outer = $('<div class="multi-combo-box"></div>');
        _this._outer.html(_this._el.attr('header'));
        const icon = $('<span class="arrow-icon"></span>');
        icon.click(function (e) {
            if (_this._allItemElements) {
                for (const key in _this._allItemElements) {
                    if (_this._allItemElements[key].selected === true) {
                        e.stopImmediatePropagation();
                        _this._clear();
                        break;
                    }
                }
            }
        });
        _this._outer.append(icon);

        _this._outer.click(_this._click);

        _this.shadowOuter = $('<div class="combo-box-shadow-outer"></div>');
        _this._outer.append(_this.shadowOuter);

        _this.dropDown = $('<div class="drop-down"></div>');
        _this.dropDownInner = $('<div class="drop-down-inner"></div>');
        _this.dropDownInnerContent = $('<div class="drop-down-inner-content"></div>');

        const mobileHeader = $('<div class="mobile-header"><div>' + _this._el.attr('mobile-header') + '</div><span class="close"></span></div>');
        _this.dropDownInner.append(mobileHeader);
        _this.dropDownInner.append(_this.dropDownInnerContent);
        _this._renderItems();
        _this.dropDown.html(_this.dropDownInner);
        _this.dropDown.html(_this.dropDownInner);
        _this._outer.append(_this.dropDown);

        _this.dropDownButtons = $('<div class="drop-down-buttons"></div>');
        _this._clearButton = $('<button class="rounded-button transparent-bordered-button cancel-button">сбросить</button>');
        _this._applyButton = $('<button class="rounded-button green-button course-order-button"><span>применить</span></button>');
        _this.dropDownButtons.append(_this._clearButton);
        _this.dropDownButtons.append(_this._applyButton);
        _this.dropDown.append(_this.dropDownButtons);

        _this._el.replaceWith(_this._outer);

        _this.dropDown.click(function (event) {
            event.stopPropagation();
        });

        _this._applyButton.click(function () {
            _this._apply();
        });
        _this._clearButton.click(function () {
            _this._clear();
        });
        mobileHeader.find('.close').click(function () {
            _this._setOpened(false);
        });
    }

    this._renderItems = function () {
        _this.dropDownInnerContent.empty();

        const oldDescriptors = _this._allItemElements;
        _this._allItemElements = {};

        for (let i = 0; i < _this._items.length; i++) {
            const item = $('<div class="data-row"></div>');
            const key = _this._items[i].key;

            _this._allItemElements[key] = {
                element: item,
                title: _this._items[i].title,
                marked: (oldDescriptors && oldDescriptors[key] && oldDescriptors[key].marked === true) ? true : false,
                selected: (oldDescriptors && oldDescriptors[key] && oldDescriptors[key].selected === true) ? true : false
            };

            if (_this._allItemElements[key].marked === true) {
                item.addClass('selected');
            }

            if (_this._alignItems) {
                item.addClass('items-align-' + _this._alignItems);
            }
            item.append('<span></span>');
            item.append('<span></span>');
            const text = $('<div class="text">' + _this._items[i].title + '</div>');
            if (_this._minHeight) {
                text.css('min-height', this._minHeight + 'px');
            }
            item.append(text);
            _this.dropDownInnerContent.append(item);
            item.click(function (event) {
                event.stopPropagation();
                if (_this._allItemElements[key] && _this._allItemElements[key].marked === true) {
                    item.removeClass('selected');
                    _this._allItemElements[key].marked = false;
                } else {
                    item.addClass('selected');
                    _this._allItemElements[key].marked = true;
                }
            });
        }
    }

    this.SetItems = function (items) {
        _this._items = items;
        _this._renderItems();
    }

    this._click = function () {
        _this._clickTime = Date.now();
        _this._setOpened(_this._outer.hasClass('open') ? false : true);
    }

    this._setOpened = function (isOpened) {
        if (isOpened === true) {
            _this._outer.addClass('open');
            setTimeout(function () {
                _this._outer.addClass('visible');
            }, 10);
            for (let key in _this._allItemElements) {
                if (_this._allItemElements[key].marked === true && _this._allItemElements[key].selected !== true) {
                    _this._allItemElements[key].element.removeClass('selected');
                    _this._allItemElements[key].marked = _this._allItemElements[key].selected;
                }
                if (_this._allItemElements[key].marked !== true && _this._allItemElements[key].selected === true) {
                    _this._allItemElements[key].element.addClass('selected');
                    _this._allItemElements[key].marked = _this._allItemElements[key].selected;
                }
            }
        } else {
            _this._outer.removeClass('visible');
            _this._outer.removeClass('open');
        }
    }

    this.Render();

    $(window).click(function () {
        if (_this._clickTime && (Date.now() - _this._clickTime) > 50) {
            _this._setOpened(false);
        }
    });

    this._apply = function () {
        let keys = [];
        for (let key in _this._allItemElements) {
            _this._allItemElements[key].selected = _this._allItemElements[key].marked;
            if (_this._allItemElements[key].selected === true) {
                keys.push(key);
            }
        }
        _this._select(keys);
    }

    this._clear = function () {
        for (let key in _this._allItemElements) {
            _this._allItemElements[key].selected = false;
        }
        _this._select([]);
    }

    this.SetValue = function (keys) {
        for (let key in _this._allItemElements) {
            _this._allItemElements[key].element.removeClass('selected');
            _this._allItemElements[key].selected = false;
        }
        for (let key of keys) {
            if (_this._allItemElements[key]) {
                _this._allItemElements[key].element.addClass('selected');
                _this._allItemElements[key].selected = true;
            }
        }
        this._select(keys, true);
    }

    this._select = function (keys, notRiseEvent) {
        _this._setOpened(false);
        if (keys.length > 0) {
            _this._outer.addClass('has-value');
        } else {
            _this._outer.removeClass('has-value');
        }

        if (notRiseEvent !== true && parameters.onSelect) {
            parameters.onSelect(_this._name, keys.map(function (x) {
                return {
                    value: x,
                    title: _this._allItemElements[x].title
                }
            }));
        }
    }

    this.GetName = function () {
        return _this._name;
    }
}


jQuery.fn.coursesFilterGrid = function (parameters) {
    if (this.length === 0) {
        return;
    }

    let items = [];
    for (let i = 0; i < this.length; i++) {
        items.push(new CoursesFilterGrid(this[i], parameters));
    }
    return items;
}

function FormatAmountWithSeparatorForCourse(nStr, currency, decimalRound, delimeter, decimalDelimeter) {
        nStr += '';        
        if(nStr === '0' || nStr === 'null') {
                return 'по запросу';
        }
        const amount = FormatNumberWithSeparator(nStr, decimalRound, delimeter, decimalDelimeter);

        return amount + ' ' + currency;
}

function CoursesFilterGrid(el, options) {
    const _this = this;

    this._el = $(el);

    this._resultsOuter = this._el.find('.results');

    this.Apply = function (filter) {
        _this._setClass('loading');
        _this._filter(filter, _this._render);
    }

    this._loadedSourceItems = null;
    this._filter = function (filter, renderer) {

        if (_this._loadedSourceItems === null) {
            if (options.itemsLoader) {
                options.itemsLoader(function (items) {
                    _this._loadedSourceItems = items;
                    _this._filter(filter, renderer);
                })
            } else {
                _this._loadedSourceItems = [];
                _this._filter(filter, renderer);
            }
            return;
        }

        const courses = filter && filter.courses ? filter.courses.map(function (x) {
            return x.title;
        }) : [];
        const cities = filter && filter.cities ? filter.cities.map(function (x) {
            return x.title;
        }) : [];
        const lectors = filter && filter.lectors ? filter.lectors.map(function (x) {
            return x.title;
        }) : [];
        const filtererdItems = filter ? _this._loadedSourceItems.filter(function (item) {
            return (!filter.date || filter.date.getTime() === new Date(item.date.year, item.date.month - 1, item.date.day).getTime())
                && (!filter.innoeducation || item.innoeducation === true)
                && (!filter.innopro || item.innopro === true)
                && (!filter.innoonline || item.innoonline === true)
                && (!filter.innobasic || item.innobasic === true)
                && (!filter.courses || filter.courses.length === 0 || courses.indexOf(item.title) >= 0)
                && (!filter.cities || filter.cities.length === 0 || cities.indexOf(item.city) >= 0)
                && (!filter.lectors || filter.lectors.length === 0 || lectors.indexOf(item.lector) >= 0)
        }) : _this._loadedSourceItems;
        renderer(filtererdItems);
        if (options.onDataLoaded) {
            options.onDataLoaded(filtererdItems);
        }
    }

    this._render = function (items) {
        if (items && items.length > 0) {
            let html = '';
            let counter = 1;
            for (let item of items) {
                const date = new Date(item.date.year, item.date.month - 1, item.date.day);
                const additionalClass = counter > options.alwaysVisibleCount ? ' hidden' : '';

                let classString = ''
                if (item.innoeducation === true) {
                    //classString += 'innoeducation';
                    classString += 'innopro';
                }
                if (item.innopro === true) {
                    classString += 'innopro';
                }
                if (item.innoonline === true) {
                    classString += 'innoonline';
                }
                if (item.innobasic === true) {
                    classString += 'innobasic';
                }
                if (item.foralllevels === true) {
                    classString += 'foralllevels';
                }

                let itemHtml = '<div class="course-item ' + classString + additionalClass + '">';
                itemHtml += '<div class="image">';
                itemHtml += '<img src="' + item.image + '" />';
                itemHtml += '<div>';
                itemHtml += '<div class="labels">';
                if (item.hasInstallmentPlan === true) {
                    itemHtml += '<div class="label">есть рассрочка</div>';
                }
                if (item.forBeginners === 'Y') {
                    itemHtml += '<div class="label">для начинающих</div>';
                }
                if (item.innoeducation === true) {
                    itemHtml += '<div class="label innoeducation">INNOEDUCATION<div>обучение</div></div>';
                }
                if (item.innopro === true) {
                    itemHtml += '<div class="label innoeducation innopro">INNOPRO<div>для продвинутых</div></div>';
                }
                if (item.innoonline === true) {
                    itemHtml += '<div class="label innoeducation innoonline">INNO ONLINE<div>онлайн формат</div></div>';
                }
                if (item.innobasic === true) {
                    itemHtml += '<div class="label innoeducation innobasic">INNOBASIC<div>базовый уровень</div></div>';
                }
                if (item.foralllevels === true) {
                    itemHtml += '<div class="label innoeducation foralllevels">FOR ALL LEVELS<div>для всех уровней</div></div>';
                }
                itemHtml += '</div>';
                if (item.is_place === 'Y'){
                    itemHtml += '<div class="course--place">Необходимо уточнить наличие мест</div>';
                }
                itemHtml += '<a class="title" href="' + item.href + '">' + item.title + '</a>';
                itemHtml += '</div>';
                itemHtml += '</div>';
                itemHtml += '<div class="description">';
                itemHtml += '<a class="title-description" href="' + item.href + '">' + item.title + '</a>';
                itemHtml += '<div class="lector-image" style="background-image: url(\'' + item.lectorImage + '\');"></div>';
                itemHtml += '<a class="lector-info" href="' + item.lectorHref + '">';
                itemHtml += '<div class="lector-title">лектор</div>';
                itemHtml += '<div class="lector-name">' + item.lector + '</div>';
                itemHtml += '<div class="lector-position">' + item.lectorPosition + '</div>';
                itemHtml += '</a>';
                itemHtml += '<div class="course-info">';
                if (item.date_end > 0) {
                    const dateEnd = new Date(item.date.year, item.date.month - 1, item.date_end);
                    itemHtml += '<div class="date"><div>дата</div><div>' + date.toLocaleDateString('ru-RU', {
                        day: 'numeric'
                    }) + '-' + dateEnd.toLocaleDateString('ru-RU', {
                        month: 'long',
                        day: 'numeric'
                    }) + '</div></div>';
                } else {
                    itemHtml += '<div class="date"><div>дата</div><div>' + date.toLocaleDateString('ru-RU', {
                        month: 'long',
                        day: 'numeric'
                    }) + '</div></div>';
                }
                itemHtml += '<div class="time"><div>время</div><div>' + _this._renderTime(item.time) + '</div></div>';
                //itemHtml += '<div class="city"><div>город</div><div>' + (!!item.adress ? item.adress : item.city) + '</div></div>';
                itemHtml += '<div class="city"><div>город</div><div>' + item.city + '</div></div>';
                if (item.actual_price) {
                    itemHtml += '<div class="price"><div>цена</div>';
                    itemHtml += '<div class="price_values tooltip-container">';

                    itemHtml += '<span class="old_price">' + 
                        FormatAmountWithSeparatorForCourse(item.price, '₽', 0) + 
                        '</span>';

                    itemHtml += '<span class="actual_price">' + 
                        FormatAmountWithSeparatorForCourse(item.actual_price, '₽', 0) + 
                        '</span>';

                    if (item.actual_price_description) {
                        itemHtml += '<span class="tooltip-item tooltip-blue">' +
                            'Скидка действует в срок до ' + 
                            item.actual_price_description +
                            ' на ограниченное количество мест. Подробности по телефону и у менеджера' +
                            '</span>';
                    }

                    itemHtml += '</div></div>';
                } else {
                    itemHtml += '<div class="price"><div>цена</div><div>' + FormatAmountWithSeparatorForCourse(item.price, '₽', 0) + '</div></div>';
                }
                itemHtml += '</div>';
                itemHtml += '<div class="buttons">';

                item.innoeducation = false;

                const orderButtonClass = item.innoeducation === true ? 'white-button' : 'green-button';
                const aboutButtonClass = item.innoeducation === true ? 'transparent-button' : 'transparent-bordered-button';

                let href = '',
                    cl = 'course-order-button',
                    text = 'Записаться';

                if (!!item.mts_link){
                    href = ' href="' + item.mts_link + '" target="_blank" ';
                    cl = '';
                    text = 'Регистрация'
                }

                // itemHtml += '<a class="rounded-button ' + orderButtonClass + ' ' + cl + '" ' + href + ' course-id="' + item.courseId + '" course-name="' + _this._htmlEscape(item.title) + '" course-date-time="' + item.dateTimeForSending + '" course-display-date-time="' + date.toLocaleDateString('ru-RU', {
                //     month: 'long',
                //     day: 'numeric',
                //     year: 'numeric'
                // }) + ' ' + _this._renderTimeShort(item.time) + '"> <span>' + text + '</span></a>';
                if (!item.mts_link && (item.price || item.actual_price) && item.available) {
                    itemHtml += '<a class="rounded-button green-button course-buy-button" course-id="' + item.courseId + '"><span>Добавить в корзину</span></a>';
                }
                itemHtml += '<a class="rounded-button ' + aboutButtonClass + ' cancel-button" href="' + item.href + '">о курсе</a>';
                itemHtml += '</div>';
                itemHtml += '</div>';
                itemHtml += '</div>';

                html += itemHtml;
                counter++;
            }
            _this._clearClass();

            _this._el.find('.results').html(html);

            if (counter - 1 > options.alwaysVisibleCount) {
                _this._el.find('.results').append('<a class="low-rounded-button transparent-green-button show-more-button show-all-courses-button">Показать еще</a>');
            }

            _this._el.find('.results .course-order-button').courseOrderWindow();
            _this._el.find('.results .show-all-courses-button').click(function () {
                _this._el.find('.results .course-item').removeClass('hidden');
                $(this).remove();
            });

            return;
        }
        _this._setClass('empty');
    }

    this._renderTimeShort = function (time) {
        if (!time) {
            return '';
        }
        if (time.from && time.to) {
            return time.from.hour + ':' + _this._renderTimePart(time.from.minutes) + ' - ' + time.to.hour + ':' + _this._renderTimePart(time.to.minutes);
        }

        return _this._renderTimePart(time.from.hour) + ':' + _this._renderTimePart(time.from.minutes);
    }

    this._renderTime = function (time) {
        if (!time) {
            return '';
        }
        if (time.from && time.to) {
            return 'с ' + _this._renderTimePart(time.from.hour) + ':' + _this._renderTimePart(time.from.minutes) + ' до ' + _this._renderTimePart(time.to.hour) + ':' + _this._renderTimePart(time.to.minutes);
        }

        return _this._renderTimePart(time.from.hour) + ':' + _this._renderTimePart(time.from.minutes);
    }

    this._renderTimePart = function (val) {
        return val > 9 ? val.toString() : ('0' + val);
    }

    this._htmlEscape = function (str) {
        return str
            .replace(/&/g, '&amp')
            .replace(/'/g, '&apos')
            .replace(/"/g, '&quot')
            .replace(/>/g, '&gt')
            .replace(/</g, '&lt');
    }

    this._setClass = function (className) {
        _this._clearClass();
        _this._el
            .addClass(className);
    }

    this._clearClass = function () {
        _this._el
            .removeClass('loading')
            .removeClass('empty')
            .find('.results')
            .html('');
    }

    this.Apply(null);
}
