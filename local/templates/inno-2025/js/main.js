let AT = {};

function GetOrderWordFormByCount(count) {
	const base = count % 100;
	const decimalBase = base % 10;

	if (base >= 11 && base <= 14 || decimalBase === 0 || decimalBase >= 5 && decimalBase <= 9) {
		return count + ' товаров';
	}
	if (decimalBase == 1) {
		return count + ' товар';
	}
	if (decimalBase >= 2 && decimalBase <= 4) {
		return count + ' товара';
	}
}


jQuery.fn.spinner = function (parameters) {
	if (this.length === 0) {
		return;
	}

	let items = [];
	for (let i = 0; i < this.length; i++) {
		items.push(new Spinner(this[i], parameters));
	}
	return items;
}

function Spinner(el) {
	const _this = this;
	
	this._container = $(el);
	this._spinnerShadow = null;
	
	this.Display = function() {
		if(!_this._spinnerShadow) {
			_this._spinnerShadow = $('<div class="spinner-shadow"><div class="lds-roller"><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div></div></div>');
			_this._container.append(_this._spinnerShadow);
		}
	}
	
	this.Hide = function() {
		if(_this._spinnerShadow) {
			_this._spinnerShadow.remove();
			_this._spinnerShadow = null;
		}
	}
}

function ErrorManager() {
	const _this = this;
	this._activeMessagesCounter = 0;
	this._messageTimeout = 5000;

	this.Init = function () {
	}

	this.Error = function (message) {
		_this._renderMessage("error", message);
	}

	this.Success = function (message) {
		_this._renderMessage("success", message);
	}

	this.Info = function (message) {
		_this._renderMessage("info", message);
	}

	this._renderMessage = function (level, message) {
		if (this._activeMessagesCounter === 0) {
			_this._container = $("<div class=\"message-container\"></div>");
			$("body").append(_this._container);
		}

		this._activeMessagesCounter++;

		const id = MakeRandomString(15);
		const idAttribute = _this.GetMessageIdAttribute(id);
		_this._container.append("<div id=\"" + idAttribute + "\" class=\"message " + level + "\">" + message + "<div class=\"close\"></div></div>");
		_this._container.find("#" + idAttribute).find(".close").click(function () {
			_this._removeMessage(id);
		});

		setTimeout(function () {
			_this._removeMessage(id);
		}, _this._messageTimeout);
	}

	this._removeMessage = function (id) {
		$("#" + _this.GetMessageIdAttribute(id)).remove();
		_this._activeMessagesCounter--;
		if (_this._activeMessagesCounter <= 0) {
			//_this._container.remove();
			//_this._container = null;
		}
	}

	this.GetMessageIdAttribute = function (id) {
		return "message_" + id;
	}
}

function DataAccessorHelper(errorManager) {
	const _this = this;
	
	this._errorManager = errorManager;
	
	this.ProcessApiResponse = function(response, defaultErrorMessage) {
		defaultErrorMessage = defaultErrorMessage === undefined || defaultErrorMessage === null ? "Ошибка при загрузке данных с сервера" : defaultErrorMessage;
		if(_this.IsLoadError(response)) {			
			const errorMessages = response && response.errors && response.errors.length > 0 ? response.errors.map(function (x) {
				return x.message;
			}) : ["Ошибка при загрузке информации о рекомендуемых товарах"];
			for (let i = 0; i < errorMessages.length; i++) {
				_this._errorManager.Error(errorMessages[i]);
			}
			
			return null;
		}
		
		return response.data;
	}
	
	this.IsLoadError = function (response) {
		return !response || response.status !== "success";
	}
}

function FormatNumberWithSeparator(nStr, decimalRound, delimeter, decimalDelimeter) {
	decimalRound = decimalRound === undefined ? 2 : decimalRound;
	delimeter = delimeter === undefined ? ' ' : delimeter;
	decimalDelimeter = decimalDelimeter === undefined ? '.' : decimalDelimeter;
	
	nStr += '';
	let x = nStr.split('.');
	let x1 = x[0];
	let x2 = null;
	if(decimalRound > 0) {
		x2 = x.length > 1 ? x[1] : '0';
		if(x2.length > decimalRound) {
			x2 = (parseInt(x2.substring(0, decimalRound)) + Math.round(parseFloat('0.' + x2.substring(decimalRound, x2.length)))).toString();
		}
		else if(x2.length < decimalRound) {
			const diff = decimalRound - x2.length;
			for(let i = 0; i < diff; i++) {
				x2 = x2 + "0";
			}
		}
		else {
			x2 = x2.toString();
		}
	}
	let rgx = /(\d+)(\d{3})/;
	while (rgx.test(x1)) {
		x1 = x1.replace(rgx, '$1' + delimeter + '$2');
	}
	return x1 + (x2 === null ? '' : (decimalDelimeter + x2));
}

function FormatAmountWithSeparator(nStr, currency, decimalRound, delimeter, decimalDelimeter) {
	nStr += '';
	if(nStr === '0') {
		return 'бесплатно';
	}
	const amount = FormatNumberWithSeparator(nStr, decimalRound, delimeter, decimalDelimeter);
	
	return amount + ' ' + currency;
}

function MakeRandomString(length) {
	let result = '';
	const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
	const charactersLength = characters.length;
	let counter = 0;
	while (counter < length) {
		result += characters.charAt(Math.floor(Math.random() * charactersLength));
		counter += 1;
	}
	return result;
}


jQuery.fn.customNumberInput = function (parameters) {
	if (this.length === 0) {
		return;
	}

	let items = [];
	for (let i = 0; i < this.length; i++) {
		items.push(new CustomNumberInput(this[i], parameters));
	}
	return items;
}

function CustomNumberInput(el, parameters) {
	let _this = this;

	this.sourceElement = $(el);

	this.currentValue = parseInt(this.sourceElement.val());
	this.currentStringValue = this.currentValue.toString();

	this._minVal = parseFloat(this.sourceElement.attr("min-value"));
	this._maxVal = parseFloat(this.sourceElement.attr("max-value"));
	const sourceName = this.sourceElement.attr("name");

	let newItem = $("<div class=\"custom-number-input\"><button class=\"decrement-button\">-</button><input " + (sourceName ? ("name=\"" + sourceName + "\" ") : "") + "class=\"number-input\" /><button class=\"increment-button\">+</button></div>");
	this.sourceElement.replaceWith(newItem);

	this._input = newItem.find(".number-input");

	this._setValue = function (value, isInit) {
		if (_this._minVal !== undefined && value < _this._minVal) {
			value = _this._minVal;
		}
		if (_this._maxVal !== undefined && value > _this._maxVal) {
			value = _this._maxVal;
		}
		_this._input.val(value);
		_this._valueUpdated(value, isInit);
	}

	this._valueUpdated = function (value, isInit) {
		const changed = _this.currentValue !== value;
		if (changed && !isInit) {
			_this.currentValue = value;
			if (parameters && parameters.onChange) {
				parameters.onChange({value: value, element: _this});
			}
		}
	}

	this._input.on("keyup", function (el) {
		if (el.target.value === '') {
			return;
		}
		let newVal = parseFloat(el.target.value);
		_this._setValue(newVal, false);
	});
	this._input.on("focusout", function (el) {
		if (el.target.value === '') {
			_this._setValue(this._minVal ? this._minVal : 0, false);
		}
	});
	newItem.find(".decrement-button").click(function () {
		const newVal = _this.currentValue - 1;
		_this._setValue(newVal, false);
	});
	newItem.find(".increment-button").click(function () {
		const newVal = _this.currentValue + 1;
		_this._setValue(newVal, false);
	});

	this._setValue(this.currentValue, true);
}

jQuery.fn.customCheckBox = function (parameters) {
	if (this.length === 0) {
		return;
	}

	let items = [];
	for (let i = 0; i < this.length; i++) {
		items.push(new CustomCheckBox(this[i], parameters));
	}
	return items;
}

function CustomCheckBox(el, parameters) {
	let _this = this;

	this.sourceElement = $(el);
	this.sourceElement.hide();

	this._item = $("<div class=\"custom-checkbox\"></div>");
	this.sourceElement.after(this._item);

	this._currentValue;

	this.SetValue = function (val) {
		this._currentValue = val;
		_this.sourceElement[0].checked = val === true;
		if (val === null) {
			_this._item.removeClass("checked");
			_this._item.removeClass("unchecked");
		} else if (val === true) {
			_this._item.removeClass("unchecked");
			_this._item.addClass("checked");
		} else {
			_this._item.addClass("unchecked");
			_this._item.removeClass("checked");
		}
	}

	this.SetValue(this.sourceElement[0].checked);

	this._item.click(function () {
		let value = _this._currentValue === true ? false : true;

		_this.SetValue(value);
		if (parameters && parameters.onChange) {
			parameters.onChange({value: value, element: _this});
		}
	});
}

jQuery.fn.managerInfoAnimator = function () {
	if (this.length === 0) {
		return;
	}

	for (let i = 0; i < this.length; i++) {
		new ManagerInfoAnimator(this[i]);
	}
}

function ManagerInfoAnimator(el) {
	const _this = this;
	this._rootElement = $(el);
	this._button = this._rootElement.find(".collapse-button");
	this._phoneAndEmail = this._rootElement.find(".manager-phone-email");
	this._managerContactsHidden = true;
	
	this._button.click(function () {
		if (_this._managerContactsHidden) {
			_this._button.removeClass("arrow-down-icon");
			_this._button.addClass("arrow-up-icon");
			_this._phoneAndEmail.addClass("active");
		} else {
			_this._button.removeClass("arrow-up-icon");
			_this._button.addClass("arrow-down-icon");
			_this._phoneAndEmail.removeClass("active");
		}
		_this._managerContactsHidden = !_this._managerContactsHidden;
	});
	
}

var activePopupCounter = 0;
function ModalWindowManager() {
	const _this = this;
	
	this.RenderWindow = function(options) {
		const idAttribute = options.id ? (' id="' + options.id + '"') : '';
		const className = options.class ? (' ' + options.class) : '';
		_this.shadowBackground = $('<div class="popup-shadow-outer">' + 
			'<div class="popup-shadow-inner">' + 
				'<div' + idAttribute + ' class="popup-window' + className + '">' + 
					'<div class="popup-header"></div>' + 
					'<div class="pre-content"></div>' + 
					'<div class="content"></div>' + 
					'<div class="post-content"></div>' + 
					'<div class="close-big-icon close-button"></div>' + 
				'</div>' + 
			'</div>' + 
		'</div>');
		$('body').append(_this.shadowBackground);
		_this.shadowBackground.find('.close-button').click(function() { _this.Close(); });
		_this._popupWindow = _this.shadowBackground.find('.popup-window');
		_this._header = _this.shadowBackground.find('.popup-header');
		_this._content = _this.shadowBackground.find('.content');
		_this._preContent = _this.shadowBackground.find('.pre-content');
		_this._postContent = _this.shadowBackground.find('.post-content');		
		
		if(options.header) {
			_this.SetHeader(options.header);
		}
		if(options.width) {
			_this._popupWindow.css("width", options.width);
		}
		
		_this.ChangePopupCounter(true);
		return _this;
	}
	
	this.Close = function() {
		_this.ChangePopupCounter(false);
		_this.shadowBackground.remove();
	}
	
	this.SetHeader = function(header) {
		_this._header.text(header);
		return _this;
	}
	
	this.GetWindow = function() {
		return _this._popupWindow;
	}
	
	this.SetContent = function(content) {
		_this._content.html(content);
		return _this;
	}
	
	this.GetContent = function() {
		return _this._content;
	}
	
	this.SetPreContent = function(content) {
		_this._preContent.html(content);
		return _this;
	}
	
	this.GetPreContent = function() {
		return _preContent._content;
	}
	
	this.SetPostContent = function(content) {
		_this._postContent.html(content);
		return _this;
	}
	
	this.GetPostContent = function() {
		return _this._postContent;
	}
	
	this.ChangePopupCounter = function(isIncrement) {
		activePopupCounter += isIncrement === true ? 1 : -1;
		if(activePopupCounter > 0) {
			$('body').css('overflow', 'hidden');
		}
		else {
			$('body').css('overflow', 'auto');
		}
	}
}

function Switcher(selector, clickHandler) {
	const _this = this;
	
	this._root = $(selector);
	this._elements = this._root.children("div");
	
	this._elements.click(function() {
		_this._elements.removeClass("active");
		$(this).addClass("active");
		if(clickHandler) {
			clickHandler($(this));
		}
	});
	
	this.SelectByIndex = function(index) {
		_this._elements[index].click();
	}
	
	this.GetElements = function() {
		return _this._elements;
	}
}

jQuery.fn.lineInputWithCheck = function () {
	if (this.length === 0) {
		return;
	}

	let toReturn = [];
	for (let i = 0; i < this.length; i++) {
		toReturn.push(new LineInputWithCheck(this[i]));
	}
	return toReturn;
}

/** Короткая функция проверки ИНН юрлиц, физлиц и ИП
 * @param {string} value - строка для проверки
 * @return boolean
 */
function checkInnShort(value){
	if(typeof value !== 'string' ||
		(value.length !== 10 && value.length !== 12) ||
		value.split('').some((symbol) => isNaN(Number(symbol)))
	) return false;

	if(value.length === 10){
		return Number(value[9]) === (value.split('').slice(0, -1)
				.reduce(
					(summ, symbol, index) =>
						[2, 4, 10, 3, 5, 9, 4, 6, 8][index] * Number(symbol) + summ,
					0)
			% 11) % 10;

	}else if(value.length === 12){
		let checkSumOne = (value.split('').slice(0, -2)
				.reduce(
					(summ, symbol, index) =>
						[7, 2, 4, 10, 3, 5, 9, 4, 6, 8][index] * Number(symbol) + summ,
					0)
			% 11 ) % 10;

		let checkSumTwo = (value.split('').slice(0, -1)
				.reduce(
					(summ, symbol, index) =>
						[3, 7, 2, 4, 10, 3, 5, 9, 4, 6, 8][index] * Number(symbol) + summ,
					0)
			% 11 ) % 10;

		return (checkSumOne === Number(value[10]) && checkSumTwo === Number(value[11]));
	}
}

function LineInputWithCheck(el) {
	const _this = this;
	
	const sourceElement = $(el);
	
	let value = sourceElement.attr("value");
	value = value === undefined || value === null ? '' : value;
	
	this._propertyName = sourceElement.attr('li-property-name');
	
	this._liType = sourceElement.attr('li-type');
	if(this._liType === "int") {
		this._regexp = new RegExp("^\\d*$");
	}
	else if(this._liType === "double") {
		this._regexp = new RegExp("^\\d*(\\.\\d*)?$");
	}
	else if(this._liType === "email") {
		this._regexp = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
	}
	else {
		this._regexp = sourceElement.attr("li-regexp");
		if(this._regexp) {
			this._regexp = new RegExp(this._regexp);
		}
	}
	this._emptyRegex = new RegExp("^\\s*$");

	this._maxlength = sourceElement.attr("li-maxlength");
	
	const requiredAttr = sourceElement.attr('li-required');
	this.required = typeof requiredAttr !== 'undefined' && requiredAttr !== false ? true : false;
	
	this._title = sourceElement.attr("li-title");
	this._title = this._title === undefined || this._title === null ? '' : this._title;

	this._wrapper = $('<div class="one-line-input"><span>' + this._title + '</span><input id="' + sourceElement.attr('id') + '" value="' + value + '" /><span class="error-message"></span></div>');
	this._errorContainer = this._wrapper.find('.error-message');
	sourceElement.replaceWith(this._wrapper);
	
	this._inputElement = this._wrapper.children('input');
	this._inputElement.on("keyup", function() { _this.InputKeyUp(); });
	this._inputElement.on("focusout", function() { _this.Validate(); });

	if (this._maxlength !== undefined){
		this._inputElement.attr('maxlength', this._maxlength);
	}

	if (this._liType === 'tel'){
		this._inputElement.attr('type', this._liType);
	}

	this.InputKeyUp = function() {
		if(_this._liType === "address") {
			_this.AddressChanged();
		}
		else {
			_this.Validate();
		}
	}
	
	this.Validate = function() {
		let hasError = false;
		let errorMessage = '';
		const val = _this._inputElement.val();

		const isEmpty = _this._emptyRegex.test(val);
		if(_this._liType === "address" && !isEmpty && _this._addressGeocodingInfo === null) {
			hasError = true;
			errorMessage = 'Значение в поле "' + _this._title + '" должно быть выбрано из списка';
		}
		else if(isEmpty) {
			if(_this.required === true) {
				hasError = true;
				errorMessage = 'Поле "' + _this._title + '" должно быть заполнено';
			}
		}
		else if(_this._regexp) {
			if (_this._inputElement.attr('id') === 'inn-input'){
				if(!checkInnShort(val)) {
					hasError = true;
					errorMessage = 'Неверно указано значение "' + _this._title + '"';
				}
			}else{
				if(!_this._regexp.test(val)) {
					hasError = true;
					errorMessage = 'Неверно указано значение "' + _this._title + '"';
				}
			}
		}

		if(hasError === true) {
			_this._wrapper.addClass("invalid-value");
			_this._errorContainer.html(errorMessage);
		}
		else {
			_this._wrapper.removeClass("invalid-value");
		}
		
		return hasError ? false : true;
	}
	
	this.GetPropertyName = function() { 
		return _this._propertyName;
	}
	
	this.GetValue = function() {
		if(_this._liType === "int") {
			return parseInt(_this._inputElement.val());
		}
		if(_this._liType === "double") {
			return parseFloat(_this._inputElement.val());
		}
		return _this._inputElement.val();
	}
	
	this.SetValue = function(value, options) {
		if(_this._liType === "address") {
			if(!options || !options.locality) {
				_this._inputElement.val('');
				_this._addressGeocodingInfo = null;
				return;
			}
			
			_this._inputElement.val(value);
			_this._addressGeocodingInfo = {
				'locality': options.locality,
				'province': options.province ? options.province : options.locality
			}
		}
		return _this._inputElement.val(value !== undefined && value !== null ? value : '');
	}
	
	
	//address methods
	
	this._addressGeocodingInfo = null;
	this._wipeEvent = null;
	
	this.AddressChanged = function() {
		_this._addressGeocodingInfo = null;
		const searchValue = _this._inputElement.val();
		
		$.get("https://suggest-maps.yandex.ru/v1/suggest?apikey=b270651b-d80a-46c5-ad42-23a7bf7b151d&types=geo&text=" + encodeURI(searchValue) + "&lang=ru_RU&results=5&origin=jsapi2Geocoder&print_address=1&bbox=-180%2C-90%2C180%2C90", function (data) {
			if(data && data.results && data.results.length > 0) {
				if(!_this._suggestsPanel) {
					_this._suggestsPanel = $('<div class="suggests"></div>');
					_this._inputElement.after(_this._suggestsPanel);				
					$('body').bind('click.mynamespace', _this.HideSuggests);
				}
				_this._suggestsPanel.html(data.results.map(function (x) {
					let localities = [];
					let provinces = [];
					for(let i = 0; i < x.address.component.length; i++) {
						if(x.address.component[i].kind.indexOf("LOCALITY") >= 0) {
							localities.push(x.address.component[i].name)
						}
						if(x.address.component[i].kind.indexOf("PROVINCE") >= 0) {
							provinces.push(x.address.component[i].name)
						}
					}
					if(localities.length === 0 && x.address.component.length > 0) {
						localities.push(x.address.component[x.address.component.length - 1].name)
					}
					localities = localities.length > 0 ? (' locality="' + localities.join(';') + '"') : '';
					provinces = provinces.length > 0 ? (' province="' + provinces.join(';') + '"') : '';
					return '<div' + localities + provinces + '>' + x.address.formatted_address + '</div>';
				}));
				_this._suggestsPanel.children('div').click(function(el) {
					_this.SetValue(el.target.innerHTML, {
						'locality': $(el.target).attr('locality'),
						'province': $(el.target).attr('province')
					});
					_this.HideSuggests();
				})
			}
		}).fail(function (data) {
			console.error(data.message);
		});
	}
	
	this.HideSuggests = function() {
		if(_this._suggestsPanel) {
			$('body').unbind('click.mynamespace');
			_this._suggestsPanel.remove();
			_this._suggestsPanel = null;
		}
		_this.Validate();
	}
}

jQuery.fn.buttonMenu = function (options) {
	if (this.length === 0) {
		return;
	}

	let toReturn = [];
	for (let i = 0; i < this.length; i++) {		
		toReturn.push(new ButtonMenu(this[i], options));
	}
	return toReturn;
}

function ButtonMenu(el, options) {
	const _this = this;
	
	this._sourceElement = $(el);
	
	this._sourceElement.addClass("context-menu");
	
	if(options.items && options.items.length > 0) {
		let itemsDiv = $("<div></div>");
		for(let i = 0; i < options.items.length; i++) {
			const opt = options.items[i];
			const img = opt.icon ? ('<div class="icon ' + opt.icon + '" ></div>') : '';
			
			let item = $('<div>' + img + opt.text + '</div>');
			
			item.click(function(event) {
				event.stopPropagation();
				if(opt.handler) {
					opt.handler(_this._sourceElement);
				}
			});
			
			itemsDiv.append(item);
		}
		this._sourceElement.append(itemsDiv);
	}
	
	this._sourceElement.click(function(event) {
		event.stopPropagation();
		if(_this._sourceElement.hasClass("active")) {
			_this._sourceElement.removeClass("active");
		} else {
			_this._sourceElement.addClass("active");
		}
	});
}

let em = new ErrorManager();
let dah = new DataAccessorHelper(em);



$(document).ready(function () {
	em.Init();
});
