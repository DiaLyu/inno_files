/* Loaded after the stock sale.order.ajax controller and before its init(). */
window.InnoCheckout = {
    install(component) {
        const form = document.getElementById('bx-soa-order-form');
        const consent = form.elements.INNO_CONSENT;
        const hint = form.querySelector('.inno-required-hint');
        const saveSelector = '[data-save-button], .btn-order-save';

        // Render the editable stock blocks together, as on the original checkout page.
        const editSection = component.editSection;
        component.editSection = function (section) {
            if (this.result.SHOW_AUTH) return editSection.call(this, section);
            this.activeSectionId = section.id;
            editSection.call(this, section);
            BX.unbindAll(section.querySelector('.bx-soa-section-title-container'));
            section.classList.add('bx-selected');
        };
        const footer = component.getBlockFooter;
        component.getBlockFooter = function (node) {
            if (this.result.SHOW_AUTH) return footer.call(this, node);
        };
        const locationsReady = component.locationsCompletion;
        component.locationsCompletion = function () {
            if (this.result.SHOW_AUTH) return locationsReady.call(this);
            this.locationsInitialized = true;
            for (const section of [this.regionBlockNode, this.propsBlockNode]) {
                this.fixLocationsStyle(section, section);
                for (const row of section.querySelectorAll('[data-property-id-row]')) {
                    const id = row.dataset.propertyIdRow;
                    if (this.locations[id]) {
                        row.style.display = '';
                        this.bindValidation(id, row);
                    }
                }
            }
            this.checkNotifications();
        };
        const pickupChanged = component.pickUpFinalAction;
        component.pickUpFinalAction = function () {
            const previous = this.activeSectionId;
            this.activeSectionId = this.pickUpBlockNode.id;
            try {
                pickupChanged.call(this);
            } finally {
                this.activeSectionId = previous;
            }
        };

        component.editDeliveryItems = function (node) {
            const groups = new Map([
                ['pickup', {title: 'Самовывоз', items: []}],
                ['delivery', {title: 'Доставка', items: []}],
                ['agreement', {title: 'По согласованию', items: []}]
            ]);
            for (const service of this.result.DELIVERY || []) {
                let key = 'delivery';
                if (+service.ID === +this.params.INNO_PICKUP_ID) key = 'pickup';
                if (+service.ID === +this.params.INNO_AGREEMENT_ID) key = 'agreement';
                groups.get(key).items.push(service);
            }

            const list = document.createElement('div');
            list.className = 'bx-soa-pp-item-container col-sm-7';
            const tabs = document.createElement('div');
            tabs.className = 'inno-delivery-tabs';
            tabs.setAttribute('role', 'group');
            tabs.setAttribute('aria-label', 'Способ получения');
            list.append(tabs);
            const available = Array.from(groups.values()).filter(group => group.items.length);
            const active = available.find(group => group.items.some(item => item.CHECKED === 'Y')) || available[0];
            for (const group of available) {
                const tab = document.createElement('button');
                tab.type = 'button';
                tab.textContent = group.title;
                tab.setAttribute('aria-pressed', String(group === active));
                tabs.append(tab);
                const cards = group.items.map(item => this.createDeliveryItem(item));
                cards.forEach(card => {
                    card.hidden = group !== active;
                    list.append(card);
                });
                tab.addEventListener('click', () => {
                    if (group !== active) cards[0].click();
                });
            }
            const selectedService = active?.items.find(item => item.CHECKED === 'Y');
            const details = [...(selectedService?.INNO_PICKUP_INFO || [])];
            if (selectedService && +selectedService.ID === +this.params.INNO_AGREEMENT_ID) {
                details.push('Способ доставки согласует с вами менеджер.');
            }
            if (details.length) {
                const description = document.createElement('div');
                description.className = 'inno-delivery-details';
                for (const text of details) {
                    const line = document.createElement('p');
                    line.textContent = text;
                    description.append(line);
                }
                list.append(description);
            }
            const schedule = this.result.INNO_SCHEDULE;
            if (schedule) {
                const label = document.createElement('label');
                label.className = 'inno-delivery-slot';
                label.textContent = 'Дата и время доставки';
                const select = document.createElement('select');
                select.className = 'form-control';
                select.name = 'INNO_DELIVERY_SLOT';
                select.add(new Option('Выберите интервал', ''));
                for (const slot of schedule.slots) {
                    select.add(new Option(slot.date + ' · ' + slot.time, slot.key));
                }
                select.value = schedule.chosen;
                select.addEventListener('change', () => {
                    const chosen = schedule.slots.find(slot => slot.key === select.value);
                    for (const [id, value] of [[schedule.dateId, chosen?.date], [schedule.intervalId, chosen?.value]]) {
                        if (!id) continue;
                        const row = form.querySelector('[data-property-id-row="' + Number(id) + '"]');
                        row?.querySelectorAll('input:not([type=button]), select, textarea').forEach(input => {
                            if (input.type === 'radio' || input.type === 'checkbox') {
                                input.checked = !!value && input.value === value;
                            } else if (input.type !== 'hidden') {
                                input.value = value || '';
                            }
                        });
                    }
                    this.sendRequest();
                });
                label.append(select);
                list.append(label);
            }
            node.append(list);
        };

        function issues() {
            const props = Object.values(component.result?.ORDER_PROP?.properties || {});
            const errors = [];
            for (const code of ['PHONE', 'ADDRESS']) {
                const prop = props.find(item => item.CODE === code);
                const field = prop && form.querySelector('[data-property-id-row="' + Number(prop.ID) + '"] input:not([type=hidden]), [data-property-id-row="' + Number(prop.ID) + '"] textarea');
                const value = (field?.value || '').trim();
                if (code === 'PHONE' && (!/^\+?[0-9 ()-]+$/.test(value) || !/^\d{10,15}$/.test(value.replace(/\D/g, '')))) {
                    errors.push('Введите телефон с кодом города или страны.');
                }
                if (code === 'ADDRESS' && !value) errors.push('Укажите адрес получателя.');
            }
            for (const row of form.querySelectorAll('[data-property-id-row]')) {
                const property = component.validation?.properties?.[row.dataset.propertyIdRow];
                if (!property || property.REQUIRED !== 'Y') continue;
                const container = row.querySelector('.soa-property-container') || row;
                const data = component.getValidationData(property, container);
                if (data?.inputs && Array.from(data.inputs).some(input => data.func(input, false).length)) {
                    errors.push('Заполните поле «' + property.NAME + '».');
                }
            }
            if (component.result?.INNO_SCHEDULE && !form.elements.INNO_DELIVERY_SLOT?.value) {
                errors.push('Выберите доступный интервал доставки.');
            }
            if (!consent.checked) errors.push('Подтвердите согласие на обработку персональных данных.');
            return errors;
        }

        function update() {
            const errors = issues();
            const message = errors.join(' ');
            if (hint.textContent !== message) hint.textContent = message;
            form.querySelectorAll(saveSelector).forEach(button => {
                button.setAttribute('aria-disabled', String(errors.length > 0));
            });
            return errors.length === 0;
        }

        const save = component.clickOrderSaveAction;
        component.clickOrderSaveAction = function (event) {
            if (!update()) return BX.PreventDefault(event);
            return save.call(this, event);
        };
        form.addEventListener('submit', event => {
            if (!update()) event.preventDefault();
        });
        form.addEventListener('input', update);
        form.addEventListener('change', update);
        new MutationObserver(update).observe(form, {childList: true, subtree: true});
    }
};
