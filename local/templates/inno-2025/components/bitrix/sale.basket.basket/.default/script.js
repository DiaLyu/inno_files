$(function() {
    $(document).on('click','.js-basket-clear',function(){
        $.confirm({
            backgroundDismiss: true,
            escapeKey: true,
            columnClass: 'col-12 col-md-5',
            content: '<div class="text-center">Вы уверены, что хотите очистить корзину?</div>',
            title: '',
            buttons: {
                tryAgain: {
                    text: 'Очистить',
                    btnClass: 'btn-primary',
                    action: function()
                    {
                        $(".basket-item-actions-remove").click();
                    }
                },
                close: {
                    text: 'Отмена',
                }
            },

        });

        return false;
    });
});
