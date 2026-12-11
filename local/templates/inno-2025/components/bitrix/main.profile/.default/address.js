class Address {
    spinner = null;
    outerSelector = null;
    _dataAccessor = null;
    _dataAccessorHelper = null;
    _addresses = {};

    // HTML элементы
    _addressBlock = null;

    constructor(outerSelector) {
        const _this = this;
        // HTML теги
        const addAddressButtonTagId = '#add-first-address-button';
        const specifyNotationAddressTagId = '#specify-notation-address-text';
        const generalAddressBlock = '#general-address-block';


        this.outerSelector = outerSelector;
        this._addressBlock = $(outerSelector);
        this._addAddressButton = this._addressBlock.find(addAddressButtonTagId);
        this._specifyNotationAddress = this._addressBlock.find(specifyNotationAddressTagId);
        this._generalAddressBlock = this._addressBlock.find(generalAddressBlock);
        this._selectedAddressId = null;

        this._spinner = $(this.outerSelector).spinner()[0];
        this._dataAccessor = new PlacingOrderDataAccessor();
        this._dataAccessorHelper = new DataAccessorHelper(new ErrorManager());
        this._popupManager = new DeliveryAddressesPopupManagerProfile(function(address) {
            _this.installSelectedAddress(address);
            _this.reload(address ? address.id : null);
        }, dah, this._selectedAddressId);

        // Запрашиваем данные текущего адреса
        this._spinner.Display();
        this.callInit();

        this._generalAddressBlock.find('#sea-right-arrow').click(function(){
            _this._popupManager.ShowPopup();
        });

        this._addAddressButton.click(function(){
            _this._popupManager.ShowPopup();
        });
    }

    reload = function(addressId) {
        this._spinner.Display();
        if(addressId) {
            this.selectAddress(addressId);
        }
        else {
            this.callInit();
        }
    }

    selectAddress = function(addressId) {
        const _this = this;
        this._dataAccessor.SelectDeliveryAddress(addressId, function(selectResponse) {
            selectResponse = _this._dataAccessorHelper.ProcessApiResponse(selectResponse);
            if(selectResponse) {
                _this.callInit();
            }
            else {
                _this._spinner.Hide();
            }
        });
    }

    callInit = function() {
        const _this = this;

        return new Promise(function(resolve, reject) {
            $.get("/api/user/address/get/", function(response) {
                response = _this._dataAccessorHelper.ProcessApiResponse(response);
                if(response !== null) {
                    _this._addresses = response.addresses;
                    _this.installSelectedAddress();
                    _this._spinner.Hide();
                    resolve(response);
                } else {
                    _this._spinner.Hide();
                    reject(new Error("Ошибка обработки данных"));
                }
            });
        });
    };

    installSelectedAddress = function() {
        const currentAddress = this._addresses && this._addresses.find(address => {
            return address.is_used;
        });

        if(currentAddress) {
            this._addAddressButton.hide();
            this._specifyNotationAddress.hide();
            this._generalAddressBlock.show();

            this._generalAddressBlock.find("#name-p").html(currentAddress.name);
            this._generalAddressBlock.find("#address-p").html(currentAddress.address);
            this._generalAddressBlock.find("#recipient-p").html(currentAddress.person_name + ', <span class="phone">' + currentAddress.person_phone + '</span>');

            this._selectedAddressId = currentAddress.id;
        }
        else {
            this._addAddressButton.show();
            this._specifyNotationAddress.show();
            this._generalAddressBlock.hide();
        }
    }
}


class DeliveryAddressesPopupManagerProfile {
    _windowId = 'delivery-adresses';

    _dtoConverter = new OrderDtoConverter();
    _dataAccessor = new PlacingOrderDataAccessor();

    _popupManager = new ModalWindowManager();
    _phoneMaskIsSutup = false;

    _this = this;

    constructor(selectedHandler, dataAccessorHelper, selectedAddressId) {
        this.selectedHandler = selectedHandler;
        this._dataAccessorHelper = dataAccessorHelper;
        this._selectedAddressId = selectedAddressId;
        this.sourceSelectedAddressId = parseInt(selectedAddressId);
    }

    ShowPopup = function() {
        this._popupManager.RenderWindow({ width: 800, id: this._windowId});
        this.RenderContent();
    }

    _legalEntityProperties = [
        "legalEntityName",
        "legalEntityInn",
        "legalEntityKpp",
        "legalEntityBic",
        "legalEntityBill"
    ];

    _individualClientTypeId = 1;
    _legalEntityClientTypeId = 2;

    RenderContent = function() {
        const _this = this;

        this._popupManager.SetContent('<div class="delivery-addresses-list"><div></div>' +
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

        this._popupManager.SetPreContent('<div class="delivery-addresses-edit custom-switcher client-type">' +
            '<div related-to="individual-block" client-type="' + this._individualClientTypeId + '"><a>Физ. лицо</a></div>' +
            '<div related-to="legal-entity-block" client-type="' + this._legalEntityClientTypeId + '"><a>Юр. лицо</a></div>' +
            '</div>');

        this._popupManager.SetPostContent('<div class="popup-buttons-block delivery-addresses-list">' +
            '<button class="btn btn-primary btn-primary-rectangle btn-primary-white add-address-button"></button>' +
            '<button class="btn btn-primary btn-primary-rectangle select-button"></button>' +
            '</div>' +
            '<div class="popup-buttons-block delivery-addresses-edit">' +
            '<button class="btn btn-primary btn-primary-rectangle btn-primary-white cancel-save-address-button"></button>' +
            '<button class="btn btn-primary btn-primary-rectangle save-address-button"></button>' +
            '</div>')

        this._addressList = this._popupManager.GetWindow().find(".delivery-addresses-list");
        this._addressEdit = this._popupManager.GetWindow().find(".delivery-addresses-edit");
        this._pages = this._addressList.add(this._addressEdit);
        this._selectButton = this._addressList.find('.select-button');

        this._selectButton.click(function() {
            if(_this._selectedAddressId) {
                if(_this.selectedHandler) {
                    _this.selectedHandler(_this._addresses[_this._selectedAddressId]);
                }
                _this._popupManager.Close();
            }
        });
        this._addressList.find('.add-address-button').click(function() {
            _this.ShowEditPage();
        });

        this._addressEdit.find('.cancel-save-address-button').click(function() { _this.ShowAddresses(); });
        this._addressEdit.find('.save-address-button').click(function() { _this.SaveAddress(); });

        this._addressEditInputs = $('.delivery-addresses-edit .one-line-input').lineInputWithCheck();

        this._clientTypeSwitcher = new Switcher(".client-type", function(el) {
            $(".delivery-addresses-edit .client-info").hide();
            $(".delivery-addresses-edit ." + el.attr("related-to")).show();
            _this._actualClientType = el.attr("client-type");
        });

        this.InstallAddresses();
    }

    InstallAddresses = function() {
        const _this = this;
        this._pages.hide();
        this._dataAccessor.GetDeliveryAddresses(function(response) {
            _this.RenderAddresses(response);
            _this.selectedHandler();
        });
    }

    RenderAddresses = function(response) {
        const _this = this;
        response = this._dataAccessorHelper.ProcessApiResponse(response);

        this._selectButton.prop("disabled", true);
        const addresses = response && response.addresses ? response.addresses : [];

        this._pages.hide();
        this._addressList.children('div').html(this.GetAddressesHtml(addresses));

        this._addressList.find(".context-menu").buttonMenu({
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
                                if(_this.sourceSelectedAddressId !== null && _this.sourceSelectedAddressId === deletingId && _this.selectedHandler) {
                                    _this.selectedHandler(null);
                                }
                            }
                        });
                    }
                }]
        });

        $("#" + this._windowId + " .pickup-block").click(function() { _this.SelectAddress(parseInt($(this).attr('address-id'))); });

        this.ShowAddresses();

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
            this.SelectAddress(null);
        }
    }

    SelectAddress = function(selectedAddressId) {
        let finded = false;
        if(selectedAddressId) {
            const selectingElement = $("#" + this._windowId + " .pickup-block.addrId" + selectedAddressId);
            if(selectingElement.length === 1) {
                finded = true;
                $("#" + this._windowId + " .pickup-block").removeClass("active");
                selectingElement.addClass("active");
                this._selectedAddressId = selectedAddressId;
                this._selectButton.prop("disabled", false);
            }
        }

        if(finded !== true) {
            this._selectedAddressId = null;
        }
    }

    ShowAddresses = function() {
        this._pages.hide();
        this._addressList.show();
        this._popupManager.SetHeader("Адреса доставки");
    }

    ShowEditPage = function(address) {
        const _this = this;
        this._pages.hide();

        let clientTypeIndex = 0;
        if(address) {
            const elements = this._clientTypeSwitcher.GetElements();
            for(let i = 0; i < elements.length; i++) {
                if(parseInt($(elements[i]).attr("client-type")) === parseInt(address.clientType)) {
                    clientTypeIndex = i;
                    break;
                }
            }
        }
        this._clientTypeSwitcher.SelectByIndex(clientTypeIndex);

        this._editingAddressId = address ? parseInt(address.id) : undefined;

        for(let i = 0; i < this._addressEditInputs.length; i++) {
            const propertyName = this._addressEditInputs[i].GetPropertyName();
            let options = null;
            if(propertyName === 'address') {
                options = {
                    'locality': address ? address.city : null,
                    'province': address ? address.region : null,
                };
            }
            this._addressEditInputs[i].SetValue(address ? address[propertyName] : null, options);
        }

        this._addressEdit.show();
        this._popupManager.SetHeader(address ? "Редактирование адреса доставки" : "Добавить новый адрес доставки");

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

        if (!this._phoneMaskIsSutup){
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

    GetAddressesHtml = function(addresses) {
        this._addresses = {};
        if(addresses) {
            for(let i = 0; i < addresses.length; i++) {
                this._addresses[addresses[i].id] = this._dtoConverter.ConvertAddressFromDto(addresses[i]);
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

    SaveAddress = function() {
        const _this = this;
        const sourceSelectedAddressId = parseInt(this.selectedAddressId);
        const selectedHandler = this.selectedHandler;
        const clientType = parseInt(this._actualClientType);
        const address = {
            id: this._editingAddressId,
            clientType: clientType,
        };
        const errorsValidateByFields = [];

        let success = true;

        for(let i = 0; i < this._addressEditInputs.length; i++) {
            const propertyName = this._addressEditInputs[i].GetPropertyName();
            if(clientType == this._individualClientTypeId && this._legalEntityProperties.indexOf(propertyName) >= 0) {
                continue;
            }
            if(this._addressEditInputs[i].Validate() !== true) {
                errorsValidateByFields.push(this._addressEditInputs[i].GetPropertyName());
                success = false;
            }
            address[propertyName] = this._addressEditInputs[i].GetValue();
            if(propertyName === 'address') {
                var additionalAddressInfo = this._addressEditInputs[i]._addressGeocodingInfo;
                if(additionalAddressInfo) {
                    address['city'] = additionalAddressInfo.locality;
                    address['region'] = additionalAddressInfo.province;
                }
            }
        }

        if(success === true) {
            this._dataAccessor.MergeDeliveryAddress(this._dtoConverter.ConvertAddressToDto(address), function(response) {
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
$(document).ready(function(){
    new Address('#addressEdit');
});
