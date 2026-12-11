window.InnoBasket = {
    bind(basket) {
        const all = document.getElementById('inno-basket-select-all');
        const remove = document.getElementById('inno-basket-remove');
        const root = document.getElementById('basket-root');
        if (!all || !remove) return;

        const pool = basket.actionPool;
        const pending = () => !pool.isPoolEmpty() || pool.isProcessing();
        const items = () => Object.values(basket.items).filter(item => !item.NOT_AVAILABLE && !item.SHOW_RESTORE);
        function update() {
            const rows = items();
            const count = rows.filter(item => !item.DELAYED).length;
            all.checked = rows.length > 0 && count === rows.length;
            all.indeterminate = count > 0 && count < rows.length;
            all.disabled = pending() || !rows.length;
            remove.disabled = pending() || !count;
        }

        all.addEventListener('change', () => {
            const selected = all.checked;
            for (const item of items()) {
                if (selected && item.DELAYED) pool.removeDelayed(item.ID);
                if (!selected && !item.DELAYED) pool.addDelayed(item.ID);
            }
            update();
        });
        remove.addEventListener('click', () => {
            for (const item of items()) {
                if (!item.DELAYED) pool.deleteItem(item.ID);
            }
            update();
        });

        root.addEventListener('click', event => {
            if (pending() && event.target.closest('[data-entity="basket-checkout-button"]')) {
                event.preventDefault();
                event.stopImmediatePropagation();
            }
        }, true);
        const endLoader = basket.endLoader;
        basket.endLoader = function () {
            endLoader.call(this);
            update();
        };
        new MutationObserver(update).observe(root, {childList: true, subtree: true});
        update();
    }
};
