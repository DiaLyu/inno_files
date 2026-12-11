// Неавторизованный пользователь может добавить в корзину только курсы (для товаров
// каталога добавление в корзину доступно только авторизованным), поэтому для гостя
// корзина всегда состоит из курсов и её можно оформить в лёгком чекаутe /education/order/.
// Авторизованного пользователя ведём в обычный чекаут — там его корзина (курсы и/или
// товары) оформляется как один заказ.
function innoGoToCheckout() {
	window.location = window.INNO_USER_AUTHORIZED ? '/personal/cart/order/' : '/education/order/';
}

function CartDataAccessor() {
	this.LoadItems = function (loadHandler) {
		$.get("/api/basket/get/", function (data) {
			if (loadHandler) {
				loadHandler(data);
			}
		})
			.fail(function () {
				loadHandler(null);
			});
	}

	this.UpdateBasket = function (items, loadHandler) {
		$.post("/api/basket/change/", JSON.stringify({change: items}), function (data) {
			if (loadHandler) {
				loadHandler(data);
			}

			let open = $('.cart-block').hasClass('active') ? 1 : 0;
			let url = "/ajax/topbasket.php";

			$.post(url, {"BASKET_OPEN": open}, function(data) {
				$(".cart-wrapper").html(data);
			});
		})
			.fail(function () {
				loadHandler(null);
			});
	}

	this.DeletePositions = function (positionIds, loadHandler) {
		$.post("/api/basket/delete/", JSON.stringify({delete: positionIds}), function (data) {
			if (loadHandler) {
				loadHandler(data);
			}
		})
			.fail(function () {
				loadHandler(null);
			});
	}

	this.GetRecommendedProducts = function (loadHandler) {
		$.get("/api/basket/get-recommended/", function (data) {
			if (loadHandler) {
				loadHandler(data);
			}
		})
			.fail(function () {
				loadHandler(null);
			});
	}
}

function CartManager(totalOuterSelector, cartContainerSelector, cartProductsCountSelector, dataAccessorHelper) {
	let _this = this;
	this._dataAccessorHelper = dataAccessorHelper;
	this._saveItemsTimeout = 1000;
	this._cartContainerSelector = cartContainerSelector;
	this._cartProductsCountSelector = cartProductsCountSelector;
	this._dataAccessor = new CartDataAccessor();

	this.Init = function () {
		_this._container = $(_this._cartContainerSelector);
		_this._cartProductsCount = $(_this._cartProductsCountSelector);
		_this._dataAccessor.LoadItems(_this.UploadItems);
	}

	this._timeoutID = null;

	this._cartChanged = function () {
		_this._spinner.Display();
		_this.LockButtons();
		if (_this.timeoutID !== null) {
			clearTimeout(_this.timeoutID);
		}
		this.timeoutID = setTimeout(
			_this.SaveNewCartParameters,
			_this._saveItemsTimeout);
	}

	this.SaveNewCartParameters = function () {
		let toUpdate = [];
		for (let id in _this._itemsInfo) {
			toUpdate.push({
				id: id,
				quantity: _this._itemsInfo[id].quantity,
				checked: _this._itemsInfo[id].checked
			});
		}
		_this._dataAccessor.UpdateBasket(toUpdate, _this.UploadItems);
	}

	this.UploadItems = function (response) {
		response = _this._dataAccessorHelper.ProcessApiResponse(response);
			
		if(response != null) {
			_this._itemsInfo = {};
			let allChecked = true;
			let allUnchecked = true;
			if (_this.WasLoadedAnyItems(response)) {
				for (let i = 0; i < response.basket.items.length; i++) {
					const item = response.basket.items[i];
					const isChecked = item.checked === false ? false : true;
					_this._itemsInfo[item.id] = {
						quantity: item.quantity > item.maxquantity ? item.maxquantity : item.quantity,
						checked: isChecked
					}
					if (!isChecked) {
						allChecked = false;
					}
					if (isChecked) {
						allUnchecked = false;
					}
				}
			}
			_this._allChecked = allChecked === true ? true : (allUnchecked === true ? false : null);
			_this.RenderItems(response);
		}
	}

	this.RenderItems = function (response) {
		if(response != null) {
			if (!_this.WasLoadedAnyItems(response)) {
				_this._container.html("<div class=\"cart-empty\">В корзине нет товаров</div>");
			} else {
				let html = "<div class=\"order-body\">";

				html += "<div class=\"order-content\">";
				html += "<div class=\"cart-header\">";
				html += "<div class=\"cart-header-checkbox\"><input type=\"checkbox\" class=\"select-all\" /> Выбрать</div><div class=\"cart-header-delete\"><button class=\"delete-selected\">Удалить выбранное</button></div>";
				html += "</div>";
				html += "<hr />";

				for (let i = 0; i < response.basket.items.length; i++) {
					let item = response.basket.items[i];

					html += "<div class=\"product-item\">";
					html += "<div class=\"product-item-image-description-column\">";
					html += "<div class=\"product-item-checkbox-column\">";
					html += "<input productId=\"" + item.id + "\" type=\"checkbox\" class=\"select-item\" " + (_this._itemsInfo[item.id].checked ? "checked" : "") + " />";
					html += "</div>";
					html += "<div class=\"product-item-image-column\">";
					html += "<img src=\"" + item.image + "\" />";
					html += "</div>";
					html += "<div class=\"product-item-info-column\">";
					if (!item.available) {
						html += "<div class=\"product-item-not-available\">Временно нет в наличии</div>";
					}
					html += "<div class=\"product-item-article\">Артикул: " + item.article + "</div>";
					html += "<div class=\"product-item-name\"><a href=\"" + item.pageUrl + "\" target='_blank'>" + item.name + "</a></div>";
					html += "<div class=\"product-item-sku\">" + item.skutext + "</div>";
					html += "</div>";
					html += "</div>";

					html += "<div class=\"product-item-count-price-column\">";

					html += "<div class=\"product-item-count-column\">";
					html += "<input productId=\"" + item.id + "\" class=\"item-count-input\" min-value=\"1\" max-value=\"" + item.maxquantity + "\" value=\"" + _this._itemsInfo[item.id].quantity + "\" />";
					html += "</div>";

					if (item.price) {
						let actualPrice = item.price.discount ? item.price.discount : item.price.base;
						html += "<div class=\"product-item-actual-price\">" + FormatNumberWithSeparator(actualPrice) + " " + item.price.currency + "</div>";
						if (item.price.discount) {
							html += "<div class=\"product-item-discount\"><span class=\"product-item-discount-amount\">" + FormatNumberWithSeparator(item.price.base) + " " + item.price.currency + "</span>";
							if (item.price.percent) {
								html += "<span class=\"product-item-discount-percent\">-" + item.price.percent + "%</span>";
							}
							html += "</div>";
						}
					}
					html += "</div>";

					html += "</div>";
					html += "<hr />";
				}

				html += "</div>";

				html += "<div class=\"order-total\">";
				html += "<div class=\"total-header\">Ваш заказ</div>";
				html += "<div class=\"total-price-count\">";
				html += "<div class=\"total-count\">" + GetOrderWordFormByCount(response.basket.itemsCount);
				html += "</div>";
				html += "<div class=\"total-price\">";

				let actualPrice = response.basket.total.discount ? response.basket.total.discount : response.basket.total.base;
				if (response.basket.total.discount) {
					html += "<span class=\"total-discount\">" + FormatNumberWithSeparator(response.basket.total.base) + " " + response.basket.total.currency + "</span>";
				}
				html += "<span class=\"total-actual-price\">" + FormatNumberWithSeparator(actualPrice) + " " + response.basket.total.currency + "</span>";

				html += "</div>";
				html += "</div>";
				html += "<hr />";
				html += "<div class=\"total-buttons\">";
				html += "<button onclick=\"innoGoToCheckout()\" class=\"btn btn-primary btn-primary-rectangle send-order\"></button>";
				html += "<a class=\"btn btn-primary btn-primary-rectangle btn-primary-white continue-shopping\" href=\"/catalog/\"></a>";
				html += "</div>";
				html += "</div>";

				html += "</div>";
				_this._container.html(html);
				_this._cartProductsCount.html("(" + GetOrderWordFormByCount(response.basket.totalCount) + ")");

				_this.SendOrderButton = _this._container.find('.send-order');
				_this.DeleteSelectedButton = _this._container.find('.delete-selected');

				_this._container.find('.item-count-input').customNumberInput({
					onChange: function (ev) {
						_this._itemsInfo[ev.element.sourceElement.attr("productId")].quantity = ev.value;
						_this._cartChanged();
					}
				});
				_this._selectAllCheckbox = _this._container.find('.select-all').customCheckBox({
					onChange: function (ev) {
						_this.SetChecked(null, ev.value);
					}
				})[0];
				_this._selectAllCheckbox.SetValue(_this._allChecked);
				_this._selectItemsCheckboxes = _this._container.find('.select-item').customCheckBox({
					onChange: function (ev) {
						_this.SetChecked([ev.element.sourceElement.attr("productId")], ev.value);
					}
				});
				_this._container.find('.delete-selected').click(function () {
					let positionIds = [];
					for (let id in _this._itemsInfo) {
						if (_this._itemsInfo[id].checked === true) {
							positionIds.push(id);
						}
					}
					if (positionIds.length > 0) {
						_this.LockButtons();
						_this._dataAccessor.DeletePositions(positionIds, _this.UploadItems);
					}
				});


				_this._spinner = _this._container.find(totalOuterSelector).spinner();
				_this._spinner = _this._spinner.length === 1 ? _this._spinner[0] : null;
			}
		}
	}

	this.SetChecked = function (ids, value) {
		let allChecked = true;
		let allUnchecked = true;
		for (let i = 0; i < _this._selectItemsCheckboxes.length; i++) {
			const e = $(_this._selectItemsCheckboxes[i].sourceElement);
			const productId = e.attr("productId");
			if (ids === null || ids.indexOf(productId) >= 0) {
				_this._itemsInfo[productId].checked = value;
				_this._selectItemsCheckboxes[i].SetValue(value);
			}
			if (!_this._itemsInfo[productId].checked) {
				allChecked = false;
			}
			if (_this._itemsInfo[productId].checked) {
				allUnchecked = false;
			}
		}

		const allValue = allChecked === true ? true : (allUnchecked === true ? false : null);
		_this._selectAllCheckbox.SetValue(allValue);
		_this._cartChanged();
	}

	this.WasLoadedAnyItems = function (response) {
		return response && response.basket && response.basket.items && response.basket.items.length > 0;
	}

	this.LockButtons = function () {
		_this.SendOrderButton.prop("disabled", true);
		_this.DeleteSelectedButton.prop("disabled", true);
	}
}

function RecommendedProductsManager(selector, dataAccessorHelper) {
	let _this = this;
	this._dataAccessor = new CartDataAccessor();
	
	this._dataAccessorHelper = dataAccessorHelper;
	this._selector = selector;

	this.Init = function () {
		_this._container = $(_this._selector);
		_this._dataAccessor.GetRecommendedProducts(_this.RenderItems);
	}

	this.RenderItems = function (response) {
		response = _this._dataAccessorHelper.ProcessApiResponse(response);
		if (response != null && _this.WasLoadedAnyItems(response)) {
			let html = "<h3 class=\"header\">Рекомендуем</h3>";
			html += "<div class=\"recommended-products-outer\">";
			html += "<div class=\"recommended-products-inner\">";
			for (let i = 0; i < response.length; i++) {
				const item = response[i];
				html += "<div class=\"recommended-product\">";
				html += "<div class=\"recommended-product-image\">";
				html += "<img src=\"" + item.image + "\">";
				html += "</div>";
				html += "<div class=\"product-item-article\">Артикул: " + item.article + "</div>";
				html += "<div class=\"product-item-name\"><a href=\"" + item.link + "\">" + item.name + "</a></div>";
				html += "<div class=\"product-item-sku\">" + item.skutext + "</div>";

				if (item.price) {
					let actualPrice = item.price.discount ? item.price.discount : item.price.base;
					html += "<div class=\"product-item-actual-price\">" + FormatNumberWithSeparator(actualPrice) + " " + item.price.currency + "</div>";
					if (item.price.discount) {
						html += "<div class=\"product-item-discount\"><span class=\"product-item-discount-amount\">" + FormatNumberWithSeparator(item.price.base) + " " + item.price.currency + "</span>";
						if (item.price.percent) {
							html += "<span class=\"product-item-discount-percent\">-" + item.price.percent + "%</span>";
						}
						html += "</div>";
					}
				}
				html += "<a href=\"" + item.link + "\" class=\"btn btn-primary btn-primary-rectangle add-to-cart\"></a>";

				html += "</div>";
			}
			html += "</div>";
			html += "</div>";
			_this._container.html(html);
		}
	}

	this.WasLoadedAnyItems = function (response) {
		return response && response.length > 0;
	}
}
