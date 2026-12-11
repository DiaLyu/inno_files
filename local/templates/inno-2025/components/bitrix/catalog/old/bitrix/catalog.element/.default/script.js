$(function(){
  $("#views_clients").text(Math.floor(Math.random() * 5));
  $("[data-toggle='tooltip']").tooltip();
  params = {
    padding: 0,
    background: "#fff",
  }

  Fancybox.bind('.fancybox', {});

  $('.bar').on('mouseover', function(){
    $(this).addClass('hover');
    color = $(this).data('color');
    if(color != undefined){
      $(this).find('.bar-button').css({'background': color});
      $(this).find('.bar-name a').css({'color': color});
    }
  });
  $('.bar').on('mouseout', function(){
    $(this).removeClass('hover');
    if($(this).data('color') != undefined){
      $(this).find('.bar-button').css({'background': ''});
      $(this).find('.bar-name a').css({'color': ''});
    }
  });

  /**
   * Проверка на количество товаров
   */
  $(document).on("change", ".js-quantity", function(){
    var $input = $(this);
        val = parseInt($input.val());
        multiplicity = $input.data('step');
    if(val <= 0){
      val = 1;
    }
    if(multiplicity > 1){
      val = Math.ceil(val / multiplicity) * multiplicity;
    }
    $input.val(val);
  });

  $(document).on('keydown', ".js-quantity", function (e) {
    // Allow: backspace, delete, tab, escape, enter and .
    if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 110, 190]) !== -1 ||
         // Allow: Ctrl/cmd+A
        (e.keyCode == 65 && (e.ctrlKey === true || e.metaKey === true)) ||
         // Allow: Ctrl/cmd+C
        (e.keyCode == 67 && (e.ctrlKey === true || e.metaKey === true)) ||
         // Allow: Ctrl/cmd+X
        (e.keyCode == 88 && (e.ctrlKey === true || e.metaKey === true)) ||
         // Allow: home, end, left, right
        (e.keyCode >= 35 && e.keyCode <= 39)) {
         // let it happen, don't do anything
         return;
    }
    // Ensure that it is a number and stop the keypress
    if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
        e.preventDefault();
    }
  });


  /**
   * Плюс
   */
  $(document).on("click", ".js-plus", function(){
    console.log("clicked");
    var $input = $(this).parent().find("[rel='quantity']");
        multiplicity = $input.data('step'),
        max = $input.data('max'),
        val = parseInt($input.val()) + multiplicity,

    // Если попали в последнюю кратность
    last_multiplicity = max - max % multiplicity;
    if(val % multiplicity != 0 && val > last_multiplicity){
      val = last_multiplicity;
    }
    else{
      val = parseInt($input.val()) + multiplicity;
    }

    $input.val(val).change();
  });


  /**
   * Минус
   */
  $(document).on("click", ".js-minus", function(){
    var $input = $(this).parent().find("[rel='quantity']");
        multiplicity = $input.data('step'),
        max = $input.data('max'),
        val = parseInt($input.val()) + multiplicity,

    // Если попали в последнюю кратность
    last_multiplicity = max - max % multiplicity;
    if(val % multiplicity != 0 && val > last_multiplicity){
      val = last_multiplicity;
    }
    else{
      val = parseInt($input.val()) - multiplicity;
    }

    $input.val(val).change();
  });

  /**
   * Подключаем стили после загрузки документа
   */
  $(document).ready(function() {
    // Создаем тег link для стиля
    var link = $("<link/>", {
      href: "/local/templates/inno-2025/components/bitrix/catalog/.default/bitrix/catalog.element/.default/catalog.element.style.css",
      type: "text/css",
      rel: "stylesheet"
    });

    // Добавляем созданный тег link внутрь тега head
    $("head").append(link);

    //МИ Выравниваем рекомендуемые товары по высоте

    /*
    $(".bar-group").each(function(){
      //setHeight($(this).find(".bar .bar-name"), 4);
      //setHeight($(this).find(".bar"), 4);

      equalheight(document.querySelector('.bar-group'), '.bar-name')
    });
*/
  });



  $('.js-get-number')
    .closest('.first-li')
    .children('.js-set-sku-0')
    .click();

  $('.js-get-number')
    .click();

});
