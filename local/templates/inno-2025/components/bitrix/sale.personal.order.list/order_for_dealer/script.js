$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();

    $('.js-success').on('click', function() {
        let order_id = $(this).data('id'),
            todo = $(this).data('do'),
            title_text = '';

        if(todo == 'accept') {
            title_text = "Вы действительно хотите подтвердить этот заказ?";
        } else if(todo == 'pay') {
            title_text = "Вы действительно хотите отметить данный заказ как оплаченный?";
        }
        $.confirm({
            backgroundDismiss: true,
            escapeKey: true,
            columnClass: 'col-md-6 col-md-offset-3',
            title: '<div class="text-center">'+title_text+'</div>',
            content: '',
            buttons: {
                tryAgain: {
                    text: 'Подтвердить',
                    btnClass: 'btn-blue',
                    action: function()
                    {
                        $.ajax({
                            url: '/ajax/changeorderstatus.php',
                            type: 'post',
                            data: {'order_id':order_id, "todo": todo, "action": "changeStatus"},
                            success: function() {
                                console.log("++");
                                location.reload();
                            },
                            error: function() {
                                console.log("--");
                            }
                        });
                    }
                },
                close: {
                    text: 'Отмена',
                }
            }

        });
    });

    $('.js-cancel').on('click', function() {
        let order_id = $(this).data('id');
        $.confirm({
            backgroundDismiss: true,
            escapeKey: true,
            columnClass: 'col-md-6 col-md-offset-3',
            title: '<div class="text-center">Введите причину отмены?</div>',
            content: '<div class="error-status"></div><textarea class="modal-textarea" rows="5" cols="75" placeholder="Введите причину отмены"></textarea>',
            buttons: {
                tryAgain: {
                    text: 'Отправить',
                    btnClass: 'btn-blue',
                    action: function()
                    {
                        if($('.modal-textarea').val() == '') {
                            let msg = $('.error-status');
                            if(!msg.hasClass('show')) {
                                $('.error-status')
                                    .addClass('show')
                                    .append('Заполните причину отказа');
                            }
                            return false;
                        } else {
                            let cancel_text = $('.modal-textarea').val();
                            $.ajax({
                                url: '/ajax/changeorderstatus.php',
                                type: 'post',
                                data: {"order_id": order_id, "todo": "cancel", "action": "changeStatus", "text": cancel_text},
                                success: function() {
                                    console.log("++");
                                    location.reload();
                                },
                                error: function() {
                                    console.log("--");
                                }
                            });
                        }
                    }
                },
                close: {
                    text: 'Отмена',
                }
            }

        });

        /*$.ajax({
            url: '/ajax/changeorderstatus.php',
            type: 'post',
            data: {'order_id':order_id, "todo": "cancel", "action": "changeStatus"},
            success: function() {
                console.log("++");
            },
            error: function() {
                console.log("--");
            }
        });*/
    });

});
