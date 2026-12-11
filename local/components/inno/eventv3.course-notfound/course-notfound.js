
 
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
		
        //TODO: Удалить после реализации бэка
        $('.no-data-form .success').css('display', 'flex');
        setTimeout(function() { $('.no-data-form .success').css("opacity", "1"); }, 10);
        //TODO: Удалить после реализации бэка
    
        $.post( "/ajax/sendCourseQuestion.php", { name: name, phone: phone })
            .done(function( ) {
                $('.no-data-form .success').css('display', 'flex');
                setTimeout(function() { $('.no-data-form .success').css("opacity", "1"); }, 10);
            });
    });
});