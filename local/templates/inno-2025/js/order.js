function PlacingOrderDataAccessor() {	
	const _this = this;
	
	this.GetInitiateInfo = function(loadHandler) {
		let url = "/api/order/init/";
		$.get(url, function (data) {
			_this._callbackWithResult(loadHandler, data);
		})
		.fail(function () {
			_this._callbackWithResult(loadHandler, null);
		});
	}
	
	this.GetDeliveryAddresses = function(loadHandler) {
		$.get("/api/user/address/get/", function (data) {
			_this._callbackWithResult(loadHandler, data);
		})
		.fail(function () {
			_this._callbackWithResult(loadHandler, null);
		});
	}

	this.SelectDeliveryAddress = function (addressId, loadHandler) {
		if(!addressId) {
			return;
		}
		
		$.ajax({
			url: "/api/user/address/used/",
			type:"POST",
			data: JSON.stringify( {id: addressId} ),
			contentType: "application/json; charset=utf-8",
			success: function(response){
				_this._callbackWithResult(loadHandler, response);
			}
		})
		.fail(function () {
			_this._callbackWithResult(loadHandler, null);
		});
	}

	this.MergeDeliveryAddress = function (address, loadHandler) {
		if(!address) {
			return;
		}
		
		const isEdit = address.address.id ? true : false;
		$.ajax({
			url: isEdit ? "/api/user/address/edit/" : "/api/user/address/add/",
			type:"POST",
			data: JSON.stringify(address),
			contentType: "application/json; charset=utf-8",
			success: function(response){
				_this._callbackWithResult(loadHandler, response);
			}
		})
		.fail(function () {
			_this._callbackWithResult(loadHandler, null);
		});
	}

	this.DeleteDeliveryAddress = function (addressId, loadHandler) {
		if(!addressId) {
			return;
		}
		
		$.ajax({
			url: "/api/user/address/delete/",
			type:"POST",
			data: JSON.stringify({address: { id: addressId }}),
			contentType: "application/json; charset=utf-8",
			success: function(response){
				_this._callbackWithResult(loadHandler, response);
			}
		})
		.fail(function () {
			_this._callbackWithResult(loadHandler, null);
		});
	}

	this.SaveOrder = function (addressId, deliveryId, paymentId, orderComment, dateTimeInterval, loadHandler) {
		let deliveryDate = null;
		if (typeof dateTimeInterval === 'string'){
			deliveryDate = dateTimeInterval;
		} else {
			deliveryDate = dateTimeInterval && dateTimeInterval.date ? dateTimeInterval.date : undefined;
		}

		$.ajax({
			url: "/api/order/save/",
			type:"POST",
			data: JSON.stringify({
			  order: {
					addressId: addressId,
					deliveryId: deliveryId,
					paymentId: paymentId,
					delivery_date: deliveryDate,
					delivery_interval: dateTimeInterval && dateTimeInterval.time ? dateTimeInterval.time : undefined,
					comment: orderComment,
					selectInn: globalContextInno22.selectedInn ?? null,
				}
			}),
			contentType: "application/json; charset=utf-8",
			success: function(response){
				//ym(94943930,'reachGoal','new_order');
				yaCounter94943930.reachGoal('new_order');
				_this._callbackWithResult(loadHandler, response);
			}
		})
		.fail(function () {
			_this._callbackWithResult(loadHandler, null);
		});
	}
	
	this._callbackWithResult = function(loadHandler, result) {
		if (loadHandler) {
			loadHandler(result);
		}
	}
}

function PlacingOrderManager(outerSelector, itemsOuterSelector, totalOuterSelector, deliveryInfoContainerSelector, paymentMethodContainerSelector, dataAccessorHelper) {
	const _this = this;
		
	this.pickUpMethodId = 1;
	this.agreementMethodId = 4;
	
	this._dataAccessorHelper = dataAccessorHelper;
	this._dataAccessor = new PlacingOrderDataAccessor();
	this._dtoConverter = new OrderDtoConverter();
	
	this._itemsOuter = $(itemsOuterSelector);
	this._totalOuter = $(totalOuterSelector);
	this._deliveryContainer = $(deliveryInfoContainerSelector);
	this._paymentMethodContainer = $(paymentMethodContainerSelector);
	
	this._commonDeliveryMethodId = -1;
	
	this._spinner = $(outerSelector).spinner();
	this._spinner = this._spinner.length === 1 ? this._spinner[0] : null;
	
	
	this.Reload = function(addressId) {
		_this._spinner.Display();
		if(addressId) {
			_this.SelectAddress(addressId);
		}
		else {
			_this.CallInit();
		}
	}
	
	this.SelectAddress = function(addressId) {
		_this._dataAccessor.SelectDeliveryAddress(addressId, function(selectResponse) {
			selectResponse = _this._dataAccessorHelper.ProcessApiResponse(selectResponse);
			if(selectResponse) {
				_this.CallInit();
			}
			else {				
				_this._spinner.Hide();
			}
		});
	}
	
	this.CallInit = function() {
		_this._dataAccessor.GetInitiateInfo(function(response) {
			response = _this._dataAccessorHelper.ProcessApiResponse(response);
			if(response !== null) {
				_this.RenderInitialisatingInfo(response);
			}
			_this._spinner.Hide();
		});
	}
	
	this.Reload(null);
	
	this.RenderInitialisatingInfo = function(initInfo) {
		_this._selectedDeliveryMethod = null;
		_this._selectedAddressId = null;
		_this._selectedPaymentMethod = null;
		_this._selectedDateTimeItervals = {};
		_this._selectedDate = null;
		
		_this._allDeliveryMethods = {};
		_this._allDeliverySubMethods = [];

		_this._personType = parseInt(initInfo.address.person_type);
	
		const total = initInfo.basket ? initInfo.basket.total : null;
		const productsAmount = total.discount ? total.discount : total.base;
		const sourcePrice = total.discount ? total.base : null;
		_this._totalInfo = {
			actualProductsAmount: productsAmount,
			sourceProductsAmount: sourcePrice,
			currency: total.currency,
			discountPercent: total.percent ? total.percent : null,
			productsCount: initInfo.basket ? initInfo.basket.totalCount : null,
			deliveryPrice: null,
			priceWithDelivery: productsAmount
		}
		
		
		_this._allPaymentsType = initInfo.payments ? initInfo.payments : [];
		_this.RenderDeliveryMethods(initInfo.delivery, initInfo.address && initInfo.address.id ? initInfo.address : null, initInfo.type);
		_this.RenderOrderItems(initInfo.basket ? initInfo.basket.items : []);
		_this.RenderTotalBlock();
		
		_this.Validate();
	}
	
	this.RenderDeliveryMethods = function(deliveries, initAddress, userType) {
		
		let pickUpMethod = null;
		let agreementMethod = null;
				
		if(deliveries && deliveries.length > 0) {
			for(let i = 0; i < deliveries.length; i++) {
				const delivery = deliveries[i];
				const obj = { 
					title: delivery.name,
					cost: delivery.cost,
					id: delivery.type,
					period: delivery.period,
					totalWithDelivery: delivery.totalBasket.discount ? delivery.totalBasket.discount : delivery.totalBasket.base,
					imageHref: delivery.logo,
					dateTimeInterval: delivery.additional_info,
					deliveryDate: delivery.delivery_date,
				};
				if(delivery.type === _this.pickUpMethodId) {
					pickUpMethod = obj;
				}
				else if(delivery.type === _this.agreementMethodId) {
					agreementMethod = obj;
				}
				else {
					_this._allDeliverySubMethods.push(obj);
				}
				
				_this._allDeliveryMethods[obj.id] = obj;
			}
		}

		if(userType === 'user-distributor') {
			let html = '';
			
			if(agreementMethod) {
				html += '<div class="pickup-block active" style="margin-bottom: 24px;">';
					html += '<p class="sub-header">По согласованию с представителем</p>';
					html += '<p class="sub-info">' + _this.RenderPeriodAndCost(agreementMethod)  + '</p>';
					html += '<hr />';
					html += '<p>В ближайшее время менеджер с Вами свяжется для уточнения деталий доставки!</p>';
					html += '<div class="check-icon"></div>';
				html += '</div>';
			}
			
			const deliveryBlock = _this.RenderDeliveryBlock(initAddress, false);
			html += deliveryBlock.html;		
			
			_this._deliveryContainer.html(html);
			
			//Выбор адреса
			_this._deliveryContainer.find(".delivery-block .delivery-details .sea-right-arrow, .delivery-block .add-first-address-button button").click(function() {
				var daManager = new DeliveryAddressesPopupManager(_this._dataAccessorHelper, _this._dtoConverter, _this._selectedAddressId, function(address) {
					_this.InstallSelectedAddress(address);
					_this.Reload(address ? address.id : null);
				});
				daManager.ShowPopup();
			});
			this.DeliveryMethodChanged(agreementMethod.id);
		}
		else {
			if(pickUpMethod !== null || agreementMethod !== null || _this._allDeliverySubMethods.length > 0) {
				let selectorHtml = '<div class="custom-switcher method-of-obtaining">';
				let deliveryDetailsHtml = '<div class="delivery-info">';
							
				if(pickUpMethod !== null) {
					selectorHtml += '<div delivery-type="' + pickUpMethod.id + '" related-to="pickup-block"><a>' + pickUpMethod.title + '</a></div>';
					
					deliveryDetailsHtml += '<div class="pickup-block active">';
						deliveryDetailsHtml += '<p class="sub-header">Из офиса «Инно Имплант PУ»</p>';
						deliveryDetailsHtml += '<p class="sub-info">' + _this.RenderPeriodAndCost(pickUpMethod) + '</p>';
						deliveryDetailsHtml += '<hr />';
						deliveryDetailsHtml += '<p>Москва, ул. Большая Семеновская, 40с13</p>';
						deliveryDetailsHtml += '<p>пн-пт: с 09:00 - 18:00</p>';
						deliveryDetailsHtml += '<p>Проезд: м. Электрозаводская, бц «Агат», вход со стороны Золотой улицы</p>';
						deliveryDetailsHtml += '<div class="check-icon"></div>';
					deliveryDetailsHtml += '</div>';
				}
				
				
				selectorHtml += '<div delivery-type="' + _this._commonDeliveryMethodId + '" related-to="delivery-block"><a>Доставка</a></div>';
				const deliveryBlock = _this.RenderDeliveryBlock(initAddress, true);
				deliveryDetailsHtml += deliveryBlock.html;
				
				
				if(agreementMethod !== null) {
					selectorHtml += '<div delivery-type="' + agreementMethod.id + '" related-to="agreement-block"><a>' + agreementMethod.title + '</a></div>';
					
					deliveryDetailsHtml += '<div class="agreement-block">Способ доставки будет согласован позднее с Вашим менеджером</div>';
				}
				
				selectorHtml += '</div>';
				deliveryDetailsHtml += '</div>';
				
				_this._deliveryContainer.html(selectorHtml + deliveryDetailsHtml);
				
				//Выбор адреса
				_this._deliveryContainer.find(".delivery-block .delivery-details .sea-right-arrow, .delivery-block .add-first-address-button button").click(function() {
					var daManager = new DeliveryAddressesPopupManager(_this._dataAccessorHelper, _this._dtoConverter, _this._selectedAddressId, function(address) {
						_this.InstallSelectedAddress(address);
						_this.Reload(address ? address.id : null);
					});
					daManager.ShowPopup();
				});
				
				// Создание свитчера с обработчиком
				new Switcher(_this._deliveryContainer.find(".method-of-obtaining"), function(el) {
					const dType = el.attr("delivery-type");
					_this.MainDeliveryMethodChanged(dType ? parseInt(dType) : null, el);
				});
				
				// Обработчики подметодов
				if(_this._allDeliverySubMethods.length > 0) {
					_this._deliveryContainer.find(".delivery-block .delivery-option").click(function() {
						const dType = $(this).attr("delivery-type");
						_this.SecondaryDeliveryMethodChanged(dType ? parseInt(dType) : null, $(this));
					});
				}
				
				
				
				const deliveriesWithInterval = deliveryBlock.deliveriesWithInterval;
				for(let i = 0; i < deliveriesWithInterval.length; i++) {
						_this._deliveryContainer.find('.date-time-interval[delivery-type=' + deliveriesWithInterval[i].id + ']')
							.dateTimeIntervalSelector({items: deliveriesWithInterval[i].items, onChange: function(val) {
							_this._selectedDateTimeItervals[_this._selectedDeliveryMethod] = {
								date: val.date,
								time: val.time
							}
						}
					});
				}
							
				let selectedMainMethod = _this._selectedDeliveryMethod === _this.pickUpMethodId || _this._selectedDeliveryMethod === _this.agreementMethodId ? true : false;
				
				_this.MainDeliveryMethodChangedOut(selectedMainMethod === true ? _this._selectedDeliveryMethod : _this._commonDeliveryMethodId);		
			}
			else {
				this.DeliveryMethodChanged(null);
			}
		}
						
		_this._selectedAddressBlock = _this._deliveryContainer.find(".delivery-details");
		_this._addFirstAddressButton = _this._deliveryContainer.find(".add-first-address-button");
		_this.InstallSelectedAddress(this._dtoConverter.ConvertAddressFromDto(initAddress));
	}
	
	this.RenderPeriodAndCost = function(method) {
		let periodAndCost = [];
		if(method.period) {
			periodAndCost.push(method.period);
		}
		
		periodAndCost.push(FormatAmountWithSeparator(method.cost, '₽'));
		return periodAndCost.join(' — ');
	}
	
	this.RenderDeliveryBlock = function(initAddress, renderSubMethods) {
		
		let deliveryDetailsHtml = '';
		let deliveriesWithInterval = [];
		
		deliveryDetailsHtml += '<div class="delivery-block">';

		if (initAddress === null){
			deliveryDetailsHtml += '<div class="centered-label py-4"><h6>Укажите адрес доставки</h6></div>';
		}
		deliveryDetailsHtml += '<div class="centered-label address-invariant add-first-address-button"><button class="btn btn-primary btn-primary-rectangle">Добавить адрес</button></div>';
		
		deliveryDetailsHtml += '<div class="delivery-details address-invariant">';
			deliveryDetailsHtml += '<div class="sea-right-arrow"></div>';
			deliveryDetailsHtml += '<p class="delivery-title">Название</p>';
			deliveryDetailsHtml += '<p class="name-p">-</p>';
			deliveryDetailsHtml += '<p class="delivery-title">Адрес</p>';
			deliveryDetailsHtml += '<p class="address-p">-</p>';
			deliveryDetailsHtml += '<p class="delivery-title">Получатель</p>';
			deliveryDetailsHtml += '<p class="recipient-p">-</p>';					
		deliveryDetailsHtml += '</div>';
			
		if(renderSubMethods === true) {
			deliveryDetailsHtml += '<h3 class="header">Условия доставки</h3>';
			
			if(_this._allDeliverySubMethods.length > 0) {
				for(let i = 0; i < _this._allDeliverySubMethods.length; i++) {
					const subMethod = _this._allDeliverySubMethods[i];
					deliveryDetailsHtml += '<div delivery-type="' + subMethod.id + '" class="delivery-option">';
						deliveryDetailsHtml += '<div class="check-icon"></div>';
						deliveryDetailsHtml += '<div class="option-info">';
							deliveryDetailsHtml += '<div class="title-date-and-price">';
							deliveryDetailsHtml += '<div>' + subMethod.title + '</div>';
							deliveryDetailsHtml += '<div class="date-and-price">' + _this.RenderPeriodAndCost(subMethod) + '</div>';
							deliveryDetailsHtml += '</div>';
							
							deliveryDetailsHtml += '<div class="option-icon">';
							if(subMethod.imageHref) {
								deliveryDetailsHtml += '<img src="' + subMethod.imageHref + '" />';
							}
							
							deliveryDetailsHtml += '</div>';
							
							if(subMethod.dateTimeInterval) {
								deliveryDetailsHtml += '<div class="date-time-interval" delivery-type="' + subMethod.id + '"></div>';
								deliveriesWithInterval.push({id: subMethod.id, items: subMethod.dateTimeInterval});
							}
						deliveryDetailsHtml += '</div>';
					
					deliveryDetailsHtml += '</div>';
				}
			}
			else {
				if(initAddress) {
					deliveryDetailsHtml += '<div class="centered-label">По данному адресу возможна  доставка только по согласованию</div>';
				}
			}
		}
		
		deliveryDetailsHtml += '</div>';
		
		return {
			html: deliveryDetailsHtml,
			deliveriesWithInterval: deliveriesWithInterval
		};
	}
	
	this.MainDeliveryMethodChangedOut = function(deliveryTypeId) {
		$(_this.GetMainDeliveryMethodSelectorByTypeId(deliveryTypeId)).click();
	}
	
	this.MainDeliveryMethodChanged = function(deliveryTypeId, el) {
		_this._deliveryContainer.find(".delivery-info > div").hide();
		const relatedTo = el.attr("related-to");
		_this._deliveryContainer.find(".delivery-info > div." + relatedTo).show();
		if(deliveryTypeId === _this._commonDeliveryMethodId) {
			const selectedSubMethodId = _this._lastSelectedSubMethodId && _this._allDeliveryMethods[_this._lastSelectedSubMethodId]
				? _this._lastSelectedSubMethodId
				: (_this._allDeliverySubMethods.length > 0
					? _this._allDeliverySubMethods[0].id
					: null);
			_this.SecondaryDeliveryMethodChangedOut(selectedSubMethodId);
		}
		else {
			_this.DeliveryMethodChanged(deliveryTypeId);
		}
	}
	
	this.GetMainDeliveryMethodSelectorByTypeId = function(deliveryTypeId) {
		return ".method-of-obtaining > div[delivery-type=" + (deliveryTypeId ? deliveryTypeId : _this._commonDeliveryMethodId) + "]";
	}
	
	this.SecondaryDeliveryMethodChangedOut = function(deliveryTypeId) {
		if(deliveryTypeId) {
			_this._deliveryContainer.find(this.GetSecondaryDeliveryMethodSelectorByTypeId(deliveryTypeId)).click();
		}
		else {
			_this.SecondaryDeliveryMethodChanged(null, null);
		}
	}
	
	this.SecondaryDeliveryMethodChanged = function(deliveryTypeId, el) {
		_this._deliveryContainer.find(".delivery-block .delivery-option").removeClass("active");
		if(el) {
			el.addClass("active");
		}
		_this._lastSelectedSubMethodId = deliveryTypeId
		_this.DeliveryMethodChanged(deliveryTypeId);
	}
	
	this.GetSecondaryDeliveryMethodSelectorByTypeId = function(deliveryTypeId) {
		return ".delivery-block .delivery-option[delivery-type=" + deliveryTypeId + "]";
	}
	
	this.DeliveryMethodChanged = function(deliveryTypeId) {
		_this._selectedDeliveryMethod = deliveryTypeId;

		if (deliveryTypeId === 53){
			_this._selectedDate = _this._allDeliveryMethods[deliveryTypeId].deliveryDate;
		}
		
		const dMethod = deliveryTypeId ? _this._allDeliveryMethods[deliveryTypeId] : null;

		var selected = document.querySelector('.date-interval-inner .active')
		if(!!selected && selected.getAttribute('data-cost') && selected.closest('div[delivery-type]').getAttribute('delivery-type') == deliveryTypeId){
			var cost = parseFloat(selected.getAttribute('data-cost')),
				total = parseFloat(selected.getAttribute('data-total'))

			dMethod.totalWithDelivery = total
		
			dMethod.cost = cost
		}

		_this._totalInfo.deliveryPrice = dMethod ? dMethod.cost : null;
		_this._totalInfo.priceWithDelivery = dMethod ? dMethod.totalWithDelivery : null;
		_this.RenderTotalBlock();		

		let paymentMethods = [];
		if(dMethod && _this._allPaymentsType && _this._allPaymentsType.length > 0) {
			for(let i = 0; i < _this._allPaymentsType.length; i++) {
				if(_this._allPaymentsType[i].availableDelivery && _this._allPaymentsType[i].availableDelivery.indexOf(deliveryTypeId) >= 0) {
					paymentMethods.push(_this._allPaymentsType[i]);
				}
			}
		}

		let selectedIndex = null;
		if(paymentMethods.length === 0) {
			_this._paymentMethodContainer.html('<div class="centered-label">Оплата по согласованию с менеджером</div>');
		}
		else {
			for(let i = 0; i < paymentMethods.length; i++) {
				if(_this._selectedPaymentMethod === paymentMethods[i].type) {
					selectedIndex = i;
					break;
				}
			}
			
			_this._paymentMethodContainer.html(paymentMethods.map(function(x) {
				let html = '<div class="method" payment-type="' + x.type + '"  person-type="' + x.personType + '">';
				if(x.logo) {
					html += '<img src="' + x.logo + '" />';
				}
				html += '<span>' + x.name + '</span>';
				html += '</div>';
				return html;
			}).join(""));
			
			_this.PaymentMethodSelected(null);
			
			_this._paymentMethodContainer.find(".method").click(function() {
				_this._paymentMethodContainer.find(".method").removeClass("active");
				$(this).addClass("active");
				
				const pType = $(this).attr("payment-type");
				_this.PaymentMethodSelected(pType ? pType : null);
			});

			_this.UpdatedPaymentMethod();
		}
		
		if(selectedIndex !== null) {
			_this._paymentMethodContainer.find(".method")[selectedIndex].click();
		}
		else {
			if(_this._selectedPaymentMethod !== null) {
				_this._selectedPaymentMethod = null;
			}
		}
		
		_this.Validate();
	}
	
	this.PaymentMethodSelected = function(paymentMethodCode) {
		_this._selectedPaymentMethod = paymentMethodCode;
	}
	
	this.InstallSelectedAddress = function(address) {
		if(address) {
			_this._addFirstAddressButton.hide();
			_this._selectedAddressBlock.show();
			
			_this._selectedAddressBlock.find(".name-p").html(address.name);
			_this._selectedAddressBlock.find(".address-p").html(address.address);
			_this._selectedAddressBlock.find(".recipient-p").html(address.recipient + ', <span class="phone">' + address.phone + '</span>');
			
			_this._selectedAddressId = address.id;
		}
		else {
			_this._addFirstAddressButton.show();
			_this._selectedAddressBlock.hide();
		}
	}
	
	this.RenderOrderItems = function(items) {
		if (!items || !items.length || items.length === 0) {
			_this._hasItems = false;
			_this._itemsOuter.html("<div class=\"centered-label\">В корзине нет товаров</div>");
		}
		else {
			_this._hasItems = true;
			let html = '';
			for (let i = 0; i < items.length; i++) {
				let item = items[i];
				html += '<div class="product-item">';
					html += '<div class="product-item-image-description-column">';
						html += '<div class="product-item-image-column"><img src="' + item.image + '"></div>';
						html += '<div class="product-item-info-column">';
							if (!item.available) {
								html += "<div class=\"product-item-not-available\"><span>Временно нет в наличии!</span> <span>Вы можете оформить предварительную</span> заявку</div>";
							}
							html += '<div class="product-item-article">Артикул: ' + item.article + '</div>';
							html += '<div class="product-item-name">' + item.name + '</div>';
							html += '<div class="product-item-sku">' + item.skutext + '</div>';
							
							html += '<div class="product-item-sub-price">';				
							if (item.price) {
								const itemPrice = _this.RecalculatePrice(item.price);
								html += itemPrice.actualPrice;
								
								if (itemPrice.priceBefore) {
									html += '<span class="discount">' + itemPrice.priceBefore + '</span>';
								}
								
								html += ' <span class="dot"></span> <span class="quantity">' + item.quantity + ' шт.</span>';
							}
							html += '</div>';	
							
						html += '</div>';
					html += '</div>';
					  html += '<div class="product-item-count-price-column">'
						const itemTotalPrice = _this.RecalculatePrice(item.total);
						html += '<div class="product-item-actual-price">' + itemTotalPrice.actualPrice + '</div>'
						if (itemTotalPrice.priceBefore) {
							html += '<div class="product-item-discount"><span class="product-item-discount-amount">' + itemTotalPrice.priceBefore + '</span>';
						}
						if (itemTotalPrice.percent) {
							html += '<span class="product-item-discount-percent">-' + itemTotalPrice.percent + '%</span>';
						}
						html += '</div>';
					  html += '</div>'
				html += '</div>';
				html += '<hr />';
			}
			_this._itemsOuter.html(html);
		}
	}
	
	this.RenderTotalBlock = function() {
		const currency = _this._totalInfo.currency ? _this._totalInfo.currency : '';		
		const totalCount = _this._totalInfo.productsCount ? _this._totalInfo.productsCount : 0;
		
		let html = '<div class="order-total-row">';
				html += '<div>' + GetOrderWordFormByCount(totalCount) + ':</div>';
				html += '<div>' + FormatAmountWithSeparator(_this._totalInfo.actualProductsAmount, currency) + '</div>';
			html += '</div>';
			if(_this._totalInfo.discountPercent) {
				html += '<div class="order-total-row">';
					html += '<div>Скидка:</div>';
					html += '<div class="discount-value">-' + _this._totalInfo.discountPercent + '%</div>';
				html += '</div>';
			}
			
			html += '<div class="order-total-row">';
				html += '<div>Стоимость доставки:</div>';
				html += '<div class="delivery-cost">';
				if(_this._totalInfo.deliveryPrice != null) {
					html += FormatAmountWithSeparator(_this._totalInfo.deliveryPrice, currency);
				}
			html += '</div></div>';
			
			html += '<hr>';
			html += '<div class="order-total-row total">';
				html += '<div>Итого:</div>';
				html += '<div>';
				if(_this._totalInfo.priceWithDelivery != null) {
					html += FormatAmountWithSeparator(_this._totalInfo.priceWithDelivery, currency);
				}
			html += '</div></div>';
			html += '<div class="total-policy">';
				html += '<input type="checkbox" class="custom-checkbox js--check-agree" name="agree" id="user--reg"  /><label for="user--reg">Я даю согласие ООО "ИнноИмплант" на обработку моих персональных данных в соответствии с <a href="/legal/inno_privacy_policy.php" target="_blank"><i>Политикой конфиденциальности</i></a> и <a href="/legal/inno_consents.php" target="_blank"><i>Согласием на обработку персональных данных</i></a></label>';
				// html += '<input type="checkbox" class="custom-checkbox js--check-agree" name="agree" id="user--reg2"  /><label for="user--reg2">Согласен на <a href="/legal/inno_consents.php" target="_blank">обработку персональных данных</a></label>';
				html += '<a href="/legal/inno_refund_policy.pdf" target="_blank">Политика возврата</a>';
			html += '</div>';
			html += '<div class="total-buttons">';
				html += '<button class="btn btn-primary btn-primary-rectangle save-order --disabled"></button>';
			html += '</div>';
			
		_this._totalOuter.html(html);
		
		_this._saveOrderButton = _this._totalOuter.find('.save-order');

		_this._saveOrderButton.click(function(){
			handleSaveOrder(function(){
				if(_this._saveOrderButton.hasClass('--disabled'))
					return;

				_this._saveOrderButton.prop("disabled", true);
				_this._spinner.Display();
/*
				console.log(_this._selectedDateTimeItervals)
				console.log(_this._selectedDeliveryMethod)
				console.log(_this._selectedDateTimeItervals[_this._selectedDeliveryMethod])
				console.log(_this._selectedDate)
				*/
				_this._dataAccessor.SaveOrder(
					_this._selectedAddressId,
					_this._selectedDeliveryMethod,
					_this._selectedPaymentMethod,
					$('.order-comment').val(),
					_this._selectedDateTimeItervals[_this._selectedDeliveryMethod] || _this._selectedDate,
					function(response) {
						response = _this._dataAccessorHelper.ProcessApiResponse(response);
						if(response && response.redirect) {
							window.location = response.redirect;
						}
						else {
							_this._saveOrderButton.prop("disabled", false);
							_this._spinner.Hide();
						}
					});
			});
		});
	}
	
	this.RecalculatePrice = function(price) {
		let toReturn = {
			actualPrice: FormatAmountWithSeparator(price.discount ? price.discount : price.base, price.currency)
		};
		if(price.discount) {
			toReturn.priceBefore = FormatAmountWithSeparator(price.base, price.currency);
		}
		if(price.percent) {
			toReturn.percent = price.percent;
		}
		return toReturn;
	}
	
	this.Validate = function() {
		if(!_this._selectedDeliveryMethod || _this._hasItems !== true) {
			_this._saveOrderButton.prop("disabled", true);
		}
		else {
			_this._saveOrderButton.prop("disabled", false);
		}
	}

	this.UpdatedPaymentMethod = function(){
		const deliveryTypeId = parseInt(_this._deliveryContainer.find(".method-of-obtaining .active").attr("delivery-type"));
		//const deliveryTypeId = parseInt(_this._deliveryContainer.find(".delivery-option.active").attr("delivery-type"));
		const methods = $('.payment-methods-inner').children();
		const deliveryMethod = $('.delivery-option.active')[0].getAttribute('delivery-type');
		const paymentMethodBlocksContextText = $('.method .subtext-one');

		//console.log(deliveryTypeId)
		//console.log(methods)
		//console.log(deliveryMethod)
		//console.log(paymentMethodBlocksContextText)

		for (let i = 0; methods.length > i; i++){
			if(methods[i].getAttribute('payment-type') === 'ukassa'){
				methods[i].style.display = 'flex';
				continue;
			}

			if (deliveryTypeId === -1 && (deliveryMethod === "51" || deliveryMethod === "55") &&
				(methods[i].getAttribute('payment-type') === 'cash' || methods[i].getAttribute('payment-type') === 'card' || methods[i].getAttribute('payment-type') === 'ukassa'))
			{
				//console.log(111)
				methods[i].style.display = 'flex';
				$(methods[i]).find('.subtext-two')[0].style.display = 'block';
			} else if ($(methods[i]).find('.subtext-two').length > 0) {
				//console.log(222)
				$(methods[i]).find('.subtext-two')[0].style.display = 'none';
			}

			if (deliveryTypeId === -1 && methods[i].getAttribute('person-type') === _this._personType
				&& methods[i].getAttribute('payment-type') === 'invoice'
				&& methods[i] !== undefined
			){
				//console.log(333)
				methods[i].style.display = 'flex';
			}
			else if (deliveryTypeId === -1 && methods[i] !== undefined
				&& methods[i].getAttribute('person-type') === _this._personType
				&& methods[i].getAttribute('payment-type') !== 'invoice'
			){
				//console.log(444)
				methods[i].style.display = 'flex';
			}
			else if (deliveryTypeId === 1 && paymentMethodBlocksContextText[i] !== undefined && methods[i] !== undefined){
				//console.log(555)
				methods[i].style.display = 'flex';
				paymentMethodBlocksContextText[i].style.display = 'block';
			}
			else if (deliveryTypeId !== 4 && paymentMethodBlocksContextText[i] !== undefined && methods[i] !== undefined){
				//console.log(666)
				methods[i].style.display = 'none';
				paymentMethodBlocksContextText[i].style.display = 'none';
			}


		}
	}
}

function OrderDtoConverter() {
	this.ConvertAddressToDto = function(address) {
		if(!address) {
			return null;
		}
		
		return {
			address: {
				id: address.id ? address.id : undefined,
				person_type: address.clientType,
				name: address.name,
				address: address.address,
				city: address.city,
				region: address.region,
				flat: address.flat,
				porch: address.entrance,
				floor: address.floor,
				person_name: address.recipient,
				person_phone: address.phone,
				person_email: address.email,
				company_name: address.legalEntityName,
				company_inn: address.legalEntityInn,
				company_kpp: address.legalEntityKpp,
				company_bik: address.legalEntityBic,
				company_bill: address.legalEntityBill
			}
		};
	}
	
	this.ConvertAddressFromDto = function(address) {
		if(!address) {
			return null;
		}
		
		return {
				id: address.id ? address.id : undefined,
				clientType: address.person_type,
				name: address.name,
				address: address.address,
				city: address.city,
				region: address.region,
				flat: address.flat,
				entrance: address.porch,
				floor: address.floor,
				recipient: address.person_name,
				phone: address.person_phone,
				email: address.person_email,
				legalEntityName: address.company_name,
				legalEntityInn: address.company_inn,
				legalEntityKpp: address.company_kpp,
				legalEntityBic: address.company_bik,
				legalEntityBill: address.company_bill
			};
	}
}

function DeliveryAddressesPopupManager(dataAccessorHelper, dtoConverter, selectedAddressId, selectedHandler) {
	const _this = this;
	this._windowId = 'delivery-adresses';
	
	const sourceSelectedAddressId = parseInt(selectedAddressId);
	_this._selectedAddressId = selectedAddressId;
	
	this._dtoConverter = dtoConverter;
	this._dataAccessorHelper = dataAccessorHelper;
	this._dataAccessor = new PlacingOrderDataAccessor();
	
	this._popupManager = new ModalWindowManager();
	this._phoneMaskIsSutup = false;
	
	this.ShowPopup = function() {
		_this._popupManager
			.RenderWindow({ width: 800, id: _this._windowId});
		_this.RenderContent();
	}
	
	this._legalEntityProperties = [
		"legalEntityName",
		"legalEntityInn",
		"legalEntityKpp",
		"legalEntityBic",
		"legalEntityBill"
	];
	
	this._individualClientTypeId = 1;
	this._legalEntityClientTypeId = 2;

	this.RenderContent = function() {
		_this._popupManager.SetContent('<div class="delivery-addresses-list"><div></div>' +
		'</div>' + 
		'<div class="delivery-addresses-edit">' + 
			'<div class="input block">' +
				'<div class="client-info legal-entity-block">' +
					'<h3 class="header">Наименование организации</h3>' +
					'<input class="one-line-input address-edit" li-title="Компания" id="legal-entity-name-input" li-property-name="legalEntityName" />' +
					'<div class="flex-row">' +
						'<div>' +
						'<input class="one-line-input address-edit" li-title="ИНН" id="inn-input" li-regexp="^(?!0)\\d{10}(?:\\d{2})?$" li-property-name="legalEntityInn" li-required />' +
						'</div>' +
						'<div>' +
						'<input class="one-line-input address-edit" li-title="КПП" id="kpp-input" li-regexp="^\\d*$" li-property-name="legalEntityKpp" />' +
						'</div>' +
						'<div>' +
						'<input class="one-line-input address-edit" li-title="БИК" id="bic-input" li-regexp="^\\d*$" li-property-name="legalEntityBic" li-required />' +
						'</div>' +
					'</div>' +
					'<input class="one-line-input address-edit" li-title="Расчетный счет" id="bill-input" li-property-name="legalEntityBill" li-required />' +
				'</div>' +
				'<div class="client-info individual-block legal-entity-block">' +
					'<h3 class="header">Адрес доставки</h3>' +
					'<input class="one-line-input address-edit" li-title="Название" id="address-name-input" li-property-name="name" li-required />' +
					'<input class="one-line-input address-edit" li-title="Адрес" id="address-input" li-property-name="address" li-type="address" li-required />' +
					'<div class="flex-row">' +
						'<div>' +
						'<input class="one-line-input address-edit" li-title="Квартира/офис" id="flat-input" li-property-name="flat" />' +
						'</div>' +
						'<div>' +
						'<input class="one-line-input address-edit" li-title="Подъезд" id="entrnace-input" li-property-name="entrance" li-type="int" />' +
						'</div>' +
						'<div>' +
						'<input class="one-line-input address-edit" li-title="Этаж" id="floor-input" li-property-name="floor" li-type="int" />' +
						'</div>' +
					'</div>' +
					'</div>' +
				'<div class="client-info individual-block legal-entity-block">' +
					'<h3 class="header">Получатель</h3>' +
					'<input class="one-line-input address-edit" li-title="Получатель" id="recipient-input" li-property-name="recipient" li-required />' +
					'<div id="popup-last-row-fields" class="flex-row">' +
						'<div>' +
						'<input class="one-line-input address-edit" li-title="Телефон" id="phone-input" li-property-name="phone" li-type="tel" li-required li-maxlength="18" />' +
						'</div>' +
						'<div>' +
						'<input class="one-line-input address-edit" li-title="E-mail" id="email-input" li-property-name="email" li-type="email" li-required />' +
						'</div>' +
					'</div>' +
				'</div>' +
			'</div>' +
		'</div>');			
		
		_this._popupManager.SetPreContent('<div class="delivery-addresses-edit custom-switcher client-type">' + 
			'<div related-to="individual-block" client-type="' + this._individualClientTypeId + '"><a>Физ. лицо</a></div>' + 
			'<div related-to="legal-entity-block" client-type="' + this._legalEntityClientTypeId + '"><a>Юр. лицо</a></div>' + 
			'</div>');
		
		_this._popupManager.SetPostContent('<div class="popup-buttons-block delivery-addresses-list">' + 
			'<button class="btn btn-primary btn-primary-rectangle btn-primary-white add-address-button"></button>' + 
			'<button class="btn btn-primary btn-primary-rectangle select-button"></button>' + 
		'</div>' + 
		'<div class="popup-buttons-block delivery-addresses-edit">' + 
			'<button class="btn btn-primary btn-primary-rectangle btn-primary-white cancel-save-address-button"></button>' + 
			'<button class="btn btn-primary btn-primary-rectangle save-address-button"></button>' + 
		'</div>')
				
		_this._addressList = _this._popupManager.GetWindow().find(".delivery-addresses-list");
		_this._addressEdit = _this._popupManager.GetWindow().find(".delivery-addresses-edit");
		_this._pages = _this._addressList.add(_this._addressEdit);
		_this._selectButton = _this._addressList.find('.select-button');
		
		_this._selectButton.click(function() {
			if(_this._selectedAddressId) {
				if(selectedHandler) {
					selectedHandler(_this._addresses[_this._selectedAddressId]);
				}
				_this._popupManager.Close();
			}
		});
		_this._addressList.find('.add-address-button').click(function() {
			_this.ShowEditPage();
		});
		
		_this._addressEdit.find('.cancel-save-address-button').click(function() { _this.ShowAddresses(); });
		_this._addressEdit.find('.save-address-button').click(function() { _this.SaveAddress(); });
		
		_this._addressEditInputs = $('.delivery-addresses-edit .one-line-input').lineInputWithCheck();
		
		_this._clientTypeSwitcher = new Switcher(".client-type", function(el) {			
			$(".delivery-addresses-edit .client-info").hide();
			$(".delivery-addresses-edit ." + el.attr("related-to")).show();
			_this._actualClientType = el.attr("client-type");
		});
		
		_this.InstallAddresses();		
	}
	
	this.InstallAddresses = function() {
		_this._pages.hide();
		this._dataAccessor.GetDeliveryAddresses(function(response) {
			_this.RenderAddresses(response);
		});
	}
	
	this.RenderAddresses = function(response) {
		response = _this._dataAccessorHelper.ProcessApiResponse(response);
		
		_this._selectButton.prop("disabled", true);
		const addresses = response && response.addresses ? response.addresses : [];
		
		_this._pages.hide();
		_this._addressList.children('div').html(_this.GetAddressesHtml(addresses));
		
		_this._addressList.find(".context-menu").buttonMenu({
			items: [{
				text: "Редактировать",
				icon: "sea-pencil",
				handler: function(menuElement) {
					_this.ShowEditPage(_this._addresses[menuElement.attr('address-id')]);
				}
			}, 
			{
				text: "Удалить",
				icon: "sea-delete",
				handler: function(menuElement) {
					const deletingId = parseInt(menuElement.attr('address-id'));
					_this._dataAccessor.DeleteDeliveryAddress(deletingId, function(response) {
						if(response != null) {
							_this.InstallAddresses();
							if(sourceSelectedAddressId !== null && sourceSelectedAddressId === deletingId && selectedHandler) {
								selectedHandler(null);
							}
						}
					});
				}
			}]
		});
				
		$("#" + _this._windowId + " .pickup-block").click(function() { _this.SelectAddress(parseInt($(this).attr('address-id'))); });

		_this.ShowAddresses();
		
		let finded = false;
		if(addresses.length > 0) {				
			for(let i = 0; i < addresses.length; i++) {
				if(addresses[i].is_used === true) {
					_this.SelectAddress(parseInt(addresses[i].id));
					finded = true;
					break;
				}
			}
		}
		if(finded === false) {
			_this.SelectAddress(null);
		}
	}
	
	this.SelectAddress = function(selectedAddressId) {
		let finded = false;
		if(selectedAddressId) {
			const selectingElement = $("#" + _this._windowId + " .pickup-block.addrId" + selectedAddressId);
			if(selectingElement.length === 1) {
				finded = true;
				$("#" + _this._windowId + " .pickup-block").removeClass("active");
				selectingElement.addClass("active");
				_this._selectedAddressId = selectedAddressId;
				_this._selectButton.prop("disabled", false);
			}
		}
		
		if(finded !== true) {
			_this._selectedAddressId = null;
		}
	}
	
	this.ShowAddresses = function() {
		_this._pages.hide();
		_this._addressList.show();
		_this._popupManager.SetHeader("Адреса доставки");
	}
	
	this.ShowEditPage = function(address) {
		_this._pages.hide();
		
		let clientTypeIndex = 0;
		if(address) {
			const elements = _this._clientTypeSwitcher.GetElements();
			for(let i = 0; i < elements.length; i++) {
				if(parseInt($(elements[i]).attr("client-type")) === parseInt(address.clientType)) {
					clientTypeIndex = i;
					break;
				}
			}
		}
		_this._clientTypeSwitcher.SelectByIndex(clientTypeIndex);
		
		_this._editingAddressId = address ? parseInt(address.id) : undefined;
		
		for(let i = 0; i < _this._addressEditInputs.length; i++) {
			const propertyName = _this._addressEditInputs[i].GetPropertyName();
			let options = null;
			if(propertyName === 'address') {
				options = {
					'locality': address ? address.city : null,
					'province': address ? address.region : null,
				};
			}
			_this._addressEditInputs[i].SetValue(address ? address[propertyName] : null, options);
		}
		
		_this._addressEdit.show();
		_this._popupManager.SetHeader(address ? "Редактирование адреса доставки" : "Добавить новый адрес доставки");

		$('#inn-input').suggestions({
			token: "74bf90e3b954e911379519b0cc1e05122c28bc6e",
			type: "PARTY",
			minChars: 10,
			/* Вызывается, когда пользователь выбирает одну из подсказок */
			onSelect: function(suggestion) {
				$('#inn-input').val(suggestion.data.inn);
				if (suggestion.type !== "INDIVIDUAL"){
					$('#kpp-input').val(suggestion.data.kpp);
				}
				$('#legal-entity-name-input').val(suggestion.data.name.short_with_opf);
			}
		});

		if (!_this._phoneMaskIsSutup){
			phoneMask($('#phone-input')[0]);
		}

		// добавляем валидацию КПП в зависимости от ИНН
		$('#inn-input').on('blur', () => {
			const innInput = this._addressEditInputs.find(item => {
				return item._propertyName === "legalEntityInn";
			});
			const kppInput = this._addressEditInputs.find(item => {
				return item._propertyName === "legalEntityKpp";
			});

			if (innInput.GetValue().length === 10){
				kppInput.required = true;
			} else {
				kppInput.required = false;
			}
		});
	}
	
	this.GetAddressesHtml = function(addresses) {
		_this._addresses = {};
		if(addresses) {
			for(let i = 0; i < addresses.length; i++) {
				_this._addresses[addresses[i].id] = _this._dtoConverter.ConvertAddressFromDto(addresses[i]);
			}
		}
		return (addresses ? addresses : []).map(function (address) {
			return '<div class="pickup-block addrId' + address.id + '" address-id="' + address.id + '">' +
				'<p class="delivery-title">Название</p>' +
				'<p>' + address.name + '</p>' +
				'<p class="delivery-title">Адрес</p>' +
				'<p>' + address.address + '</p>' +
				'<p class="delivery-title">Получатель</p>' +
				'<p>' + address.person_name + ', <span class="phone">' + address.person_phone + '</span></p>' +
				'<div class="check-icon"></div>' +
				'<div class="context-menu" address-id="' + address.id + '"></div>' +
			'</div>';
		}).join("");
	}
	
	this.SaveAddress = function() {
		const clientType = parseInt(_this._actualClientType);
		const address = {
			id: _this._editingAddressId,
			clientType: clientType,
		};
		const errorsValidateByFields = [];
		
		let success = true;

		for(let i = 0; i < _this._addressEditInputs.length; i++) {
			const propertyName = _this._addressEditInputs[i].GetPropertyName();
			if(clientType == this._individualClientTypeId && this._legalEntityProperties.indexOf(propertyName) >= 0) {
				continue;
			}
			if(_this._addressEditInputs[i].Validate() !== true) {
				errorsValidateByFields.push(_this._addressEditInputs[i].GetPropertyName());
				success = false;
			}
			address[propertyName] = _this._addressEditInputs[i].GetValue();
			if(propertyName === 'address') {
				var additionalAddressInfo = _this._addressEditInputs[i]._addressGeocodingInfo;
				if(additionalAddressInfo) {
					address['city'] = additionalAddressInfo.locality;
					address['region'] = additionalAddressInfo.province;
				}
			}
		}
		
		if(success === true) {
			_this._dataAccessor.MergeDeliveryAddress(_this._dtoConverter.ConvertAddressToDto(address), function(response) {
				response = _this._dataAccessorHelper.ProcessApiResponse(response);
				if(response !== null) {
					_this.InstallAddresses();
					if(sourceSelectedAddressId !== null && sourceSelectedAddressId === _this._editingAddressId && selectedHandler) {
						selectedHandler(address);
					}
				}
			});
		} else {
			if (errorsValidateByFields.includes('email') || errorsValidateByFields.includes('phone')){
				const phoneInputTop = $("#popup-last-row-fields").offset().top;

				$('.popup-window .content').animate({ scrollTop: phoneInputTop }, 500);
			}
		}
	}
}

jQuery.fn.dateTimeIntervalSelector = function (parameters) {
	if (this.length === 0) {
		return;
	}

	let items = [];
	for (let i = 0; i < this.length; i++) {
		items.push(new DateTimeIntervalSelector(this[i], parameters));
	}
	return items;
}

function DateTimeIntervalSelector(el, options) {
	const _this = this;	
	
	this._itemsByValue = {};
	
	this._selectedValue = {
		date: null,
		time: null
	}
	
	this._rootElement = $(el);
	let html = '<div class="date-time-interval-title">Дата доставки</div>';
	html += '<div class="date-interval-outer"><div class="date-interval-inner">';
	html += options.items.map(function(item, index) {
		let classCollection = [];
		if(item.enabled !== true) {
			classCollection.push('disabled');
		}
		_this._itemsByValue[item.date] = item;

		let str = str2 = '';

		if(typeof item.cost !== 'undefined')
			str = 'data-cost="' + item.cost + '"';

		if(typeof item.totalWithDelivery !== 'undefined')
			str2 = 'data-total="' + item.totalWithDelivery + '"';

		return '<div value="' + item.date + '" ' + str + ' ' + str2 + ' item-index="' + index + '"' + (classCollection.length > 0 ? (' class="' + classCollection.join(' ') + '"') : '') + '>' + item.displayDate + '</div>';
	}).join('');
	html += '</div></div>';
	html += '<div class="date-time-interval-title">Время доставки</div>';
	html += '<select class="light-select time-select"></select>';
	this._rootElement.html(html);
	
	this._dateItems = this._rootElement.find('.date-interval-inner > div');
	this._timeSelect = this._rootElement.find('.time-select');
	
	this._dateItems.click(function() {
		const el = $(this);
		if(el.hasClass('disabled')) {
			return;
		}
		_this._dateItems.removeClass('active');
		el.addClass('active');
		
		const dateVal = el.attr('value');

		if(_this._itemsByValue && _this._itemsByValue[dateVal] && _this._itemsByValue[dateVal].time && _this._itemsByValue[dateVal].time.length > 0) {
			let html = '';
			let selectedIndex = 0;

			for(let i = 0; i < _this._itemsByValue[dateVal].time.length; i++) {
				const x = _this._itemsByValue[dateVal].time[i];
				html += '<option ' + (i === 0 ? 'selected' : '') + ' value="' + x + '">' + x + '</option>';
				if(x === _this._selectedValue.time) {
					selectedIndex = i;
				}
			}
			_this._timeSelect.html(html);
			_this._timeSelect[0].selectedIndex = selectedIndex;
			
			_this.SetValue(dateVal, _this._itemsByValue[dateVal].time[selectedIndex]);
		}
		else {
			_this._timeSelect.html('');
			_this.SetValue(dateVal, null);
		}
	});
	
	this._timeSelect.change(function(ev) {
		_this.SetValue(_this._selectedValue.date, ev.currentTarget.value);
	});
	
	this.SetValue = function(date, time) {
		this._selectedValue.date = date;
		this._selectedValue.time = time;
		
		if(options.onChange) {
			options.onChange(this._selectedValue);
		}
	}
}