function handleSaveOrder(callback){
   if (globalContextInno22.placingOrderManager._selectedPaymentMethod === 'invoice' &&
       globalContextInno22.placingOrderManager._selectedDeliveryMethod === 1 &&
         globalContextInno22.placingOrderManager._personType !== 1){
      // Показываем/скрываем popup
      $('#innSelectBlock').css('display', 'block');
      $('#innSelectBlock .close-big-icon.close-button').click(function(){
         $('#innSelectBlock').css('display', 'none');
      });

      if (globalContextInno22.inns === undefined){
         $.get("/api/user/inn/get/", function(data){
            globalContextInno22.inns = data.data.inns;
            innSelectRenderItems(globalContextInno22.inns);
         });
      }

      $('.inn-popup .select-button').click(function(){
         globalContextInno22.selectedInn = $('.active .inn-value').html() || $('.active .inn-value').val();
         if (globalContextInno22.selectedInn !== undefined &&
             globalContextInno22.selectedInn.length > 0
         ){
            if ($('.pickup-block.inn-block.active').attr("class").split(' ').includes('custom-inn') &&
                globalContextInno22.selectedInnValid === false){
               return;
            }

            $('#innSelectBlock').css('display', 'none');
            callback();
         }
      });
   } else {
      callback();
   }
}

function innSelectRenderItems(inns){
   let html = '';
   for(let i = 0; inns.length > i; i++){
      html += `
            <div class="pickup-block inn-block">
                <div class="popup-inn-list-item-fields">
                    <div>
                        <p class="delivery-title">ИНН</p>
                        <p class="inn-value">${inns[i].company_inn}</p>
                    </div>
                    <div>
                        <p class="delivery-title">Компания</p>
                        <p>${inns[i].company_name}</p>
                    </div>
                </div>
                <div class="check-icon"></div>
            </div>`;
   }

   $('.content > .popup-inn-list').prepend(html);

   // Смена активного элемента
   $('.pickup-block.inn-block').click(function(){
      const items = $('.pickup-block.inn-block');
      for (let i = 0; items.length > i; i++){
         items[i].classList.remove('active');
      }

      this.classList.add("active")
   });

   // Проверка ИНН на регулярное выражение
   const inputInn = $('.one-line-input .inn-value');
   inputInn.keyup(function(){
      if (!/^(?!0)\d{10}(?:\d{2})?$/.test(inputInn.val())){
         $('.one-line-input').addClass('invalid-value');
         $('.one-line-input .error-message').html('ИНН введен не корректно');
         globalContextInno22.selectedInnValid = false;
      } else {
         $('.one-line-input .error-message').html('');
         $('.one-line-input').removeClass('invalid-value');
         globalContextInno22.selectedInnValid = true;
      }
   });
}