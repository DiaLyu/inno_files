 function DetailerSlider(selector) {
    this._items = $(selector).find(".detailer-slide");
    
    const _this = this;

    this.SelectUnselectItem = function(item) {
        item = $(item);
        if(item.hasClass('active')) {
            _this.UnselectItem(item);
        }
        else {
            _this.SelectItem(item);
        }
    }

    this.SelectItem = function(item) {
        item = $(item);
        this._items.removeClass('active');
        item.addClass('active');
    }

    this.UnselectItem = function(item) {
        item = $(item);
        item.removeClass('active');
    }

    if(this._items.length > 0) {
        this.SelectItem(this._items[0]);
    }

    //this._items.find('.detailer-slide-title .collapse-icon').click(function(event) {  event.stopPropagation(); _this.SelectUnselectItem($(this).parent().parent()[0]); });
    this._items.children('.detailer-slide-title').hover(function() { _this.SelectItem($(this).parent()[0]); });
    this._items.children('.detailer-slide-title').click(function() { _this.SelectItem($(this).parent()[0]); });
 }

 function BackOrderTimer(selector, offsetInSeconds) {
    const _this = this;

    this._container = $(selector);

    const dayLength = 24 * 60 * 60;
    const hourLength = 60 * 60;
    const minuteLength = 60;

    this._offsetInSeconds = offsetInSeconds;
    this._startTime = new Date();

    this.GetParts = function(valueInSeconds) {
        let values = [];
        values[0] = 0;
        if(valueInSeconds > dayLength) {
            const h = valueInSeconds % dayLength;
            values[0] = (valueInSeconds - h) / dayLength;
            valueInSeconds = h;
        }
    
        values[1] = 0;
        if(valueInSeconds > hourLength) {
            const m = valueInSeconds % hourLength;
            values[1] = (valueInSeconds - m) / hourLength;
            valueInSeconds = m;
        }
    
        values[2] = 0;
        if(valueInSeconds > minuteLength) {
            const s = valueInSeconds % minuteLength;
            values[2] = (valueInSeconds - s) / minuteLength;
            valueInSeconds = s;
        }
        values[3] = valueInSeconds;

        values[4] = _this.GetDaysLabel(values[0]);

        return values;
    }

    this.CheckValue = function() {
        const currentTime = new Date();
        const seconds = Math.round((currentTime.getTime() - _this._startTime.getTime()) / 1000);
        _this.Render(_this.GetParts(_this._offsetInSeconds > seconds ? _this._offsetInSeconds - seconds : 0));
    }
    
    this.Render = function(newValue) {
        if(!_this.prevValue) {
            _this.InitRender();
        }

        for(let i = 0 ; i < _this._containers.length; i++) {
            if(!_this.prevValue || _this.prevValue[i] != newValue[i]) {

                const allValues = _this._containers[i].find(".value-inner");

                let cValue = null;
                if(allValues.length === 1) {
                    cValue = $(allValues[0]);
                }
                if(allValues.length === 2) {
                    cValue = $(allValues[1]);
                    $(allValues[0]).remove();
                }

                const nextValue = $("<span class='value-inner' style='top: 24px;'></span>");
                nextValue.html(i ===0 || i === 4 ? newValue[i] : _this.NormalizeNumber(newValue[i]));
                nextValue.insertAfter(cValue);

                cValue.css("top", "-24px");
                setTimeout(function() { nextValue.css("top", "0px"); }, 10);
            }
        }

        _this.prevValue = newValue;
    }

    this.InitRender = function() {

        _this._container.addClass('red-timer');

        _this._container.html("<span class='days'></span> <span class='days-label'></span> <span class='hours'></span>:<span class='minutes'></span>:<span class='seconds'></span>")
    
        _this._containers = [
            _this._container.find('.days'),
            _this._container.find('.hours'),
            _this._container.find('.minutes'),
            _this._container.find('.seconds'),
            _this._container.find('.days-label')
        ];

        for(let i = 0 ; i < _this._containers.length; i++) {
            _this._containers[i].addClass('timer-value-outer');
            _this._containers[i].html("<span class='value-inner current-value' style='top: 0;'></span>");
        }
    }

    this.GetDaysLabel = function(days) {
        if(days % 10 === 1 && days % 100 !== 11) {
            return "день";
        }
        if((days % 10 === 2 && days % 100 !== 12) || (days % 10 === 3 && days % 100 !== 13) || (days % 10 === 4 && days % 100 !== 14)) {
            return "дня";
        }

        return "дней";
    }

    this.NormalizeNumber = function(val) {
        return val >= 10 ? val.toString() : ("0" + val);
    }

    setInterval(_this.CheckValue, 1000);
 }
 
 $(document).ready(function() {
    $('.no-data-form .send-button').click(function() {
        const nameInput = $('.no-data-form input.name');
        const phoneInput = $('.no-data-form input.phone');

        const name = nameInput.val();
        let allRight = true;
        if(!name) {
            nameInput.addClass('error');
            allRight = false;
        }
        else {
            nameInput.removeClass('error');
        }
    
        const phone = phoneInput.val();
        if(!phone) {
            phoneInput.addClass('error');
            allRight = false;
        }
        else {
            phoneInput.removeClass('error');
        }
    
        if(allRight !== true) {
            return;
        }
    
        $.post( "/ajax/sendCourseQuestion.php", { name: name, phone: phone })
            .done(function( ) {
                $('.no-data-form .success').css('display', 'flex');
                $('.no-data-form .success').css("opacity", "1");
            });
    });
});

$(function () {
	window.swiperGallery = new Swiper('.course-main-slider', {
		// Optional parameters
		direction: 'horizontal',
		loop: true,

		// If we need pagination
		pagination: {
			el: '.swiper-pagination-course-slider',
			clickable:true
		},
		autoplay: {
			delay: 10000,
		}
	});

    window.swiperOtherCourses = new Swiper('.courses-results.detail', {
		loop: true,
        spaceBetween: 20,

        autoplay: {
            delay: 10000,
            disableOnInteraction: false,
        },

        breakpoints: {
            320: {
                slidesPerView: 1,
                slidesPerGroup: 1,
            },
            818: {
                slidesPerView: 2,
                slidesPerGroup: 1,
                spaceBetween: 18,
            },
            1200: {
                slidesPerView: 3,
                slidesPerGroup: 1,
            },
        }
	});
});