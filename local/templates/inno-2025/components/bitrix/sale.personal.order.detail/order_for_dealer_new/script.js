$(document).ready(function () {
    $('.js-add-to-basket').on('click', function() {
        let item_id = $(this).data('item-id'),
            quantity = $(this).data('quantity');
            that = this;
        $.ajax({
            url: '/ajax/addtodealerbasket.php',
            type: 'post',
            data: {"item_id":item_id, "quantity": quantity, "action": "add"},
            success: function(data) {
                console.log("+");
                console.log(data);
                animateToBasket(that, $(that).parent());
                //location.reload();
            },
            error: function(data) {
                console.log("-");
                console.log(data);
            }
        });
        return false;
    });

    $('.js-repeat-order').on('click', function() {
        let data_order = $(this).data('repeat');
        console.log(data_order);
        $.ajax({
            url: '/ajax/addtodealerbasket.php',
            type: 'post',
            data: {"data_order":data_order, "action": "repeat"},
            success: function(data) {
                console.log("+");
                let log = JSON.parse(data);
                console.log(log);
                //location.reload();
            },
            error: function(data) {
                console.log("-");
                let log = JSON.parse(data);
                console.log(log);
            }
        });
    });
});
