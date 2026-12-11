BX.addCustomEvent('onAjaxSuccess', afterFormReload);

function afterFormReload() {
    // Вызывается после отработки JS части битриксового компонента, вызывает инициализацию Я Карт
    suggest();
    dostavistaCheckIntervals();
    //hide some fields
}
function innosubmitFormProxy(cityID){
    if(typeof window.selectedCity == 'undefined'){
        window.selectedCity = cityID;
    }else{
        if(window.selectedCity != cityID){
            $("#ORDER_PROP_30").val(' ');
            $("#ORDER_PROP_22").val(' ');
            window.selectedCity = cityID;
        }
    }
    submitFormProxy();
}

// Fordostavista
$(function(){
    $(document).on("change",'#ORDER_PROP_104',(event) => {
        submitForm();
    });
    $(document).on("change",'#ORDER_PROP_103',(event) => {
        submitForm();
    });
    // $(document).on("change",'.js-date-delivery',(event) => {
    //     submitForm();
    // });
    $(document).on("blur","#ORDER_PROP_30",(event) => {
        setTimeout("submitForm();",1000);
    });
    $(document).on("blur","#ORDER_PROP_22",(event) => {
        setTimeout("submitForm();",1000);
    });
    $(document).on("change",'.js-date-delivery',(event) => {
        let flagShowPicker = true;
        if(!$(".js-choose-date").is(":visible")){
            flagShowPicker = true;
        }
        if(flagShowPicker && window.MOBILE_APPLICATION) {
            console.log('opening');
            setTimeout("$('.js-choose-date INPUT').eq(0).click();",100);
        }

        dostavistaCheckIntervals();
    });
    dostavistaCheckIntervals();
})
function dostavistaCheckIntervals(){

    if($(".js-date-delivery").val() === 'choose-date'){
        $(".js-choose-date").show();
    }
    else{
        $(".js-choose-date").hide();
    }

    const d = new Date();
    let hour = d.getHours();

    let select = false;
    if($('#ORDER_PROP_103').is("select")){
        select =$('#ORDER_PROP_103');
    }
    if($('#ORDER_PROP_104').is("select")){
        select =$('#ORDER_PROP_104');
    }
    if(!select){
        return false;
    }

    if($(".js-date-delivery").val() === 'today') {

        Object.entries(select.find('option')).forEach(
            ([key, item]) => {
                if(key !== 'length' && key !== 'prevObject') {
                    let value = $(item).val();
                    if(key == "0"){
                        value = 17
                    }
                    if (value <= hour) {
                        select.find('option').eq(key).hide().attr("disabled", true);
                    }else{
                        select.find('option').eq(key).show().removeAttr("disabled");
                    }
                }
            }
        );

    }else{
        Object.entries(select.find('option')).forEach(
            ([key, item]) => {
                if(key !== 'length' && key !== 'prevObject') {
                    select.find('option').eq(key).show().removeAttr("disabled");
                }
            }
        );
        select.find('option').eq(0).hide().attr("disabled",true);
    }

    if(!select.find('option[selected]').is(":enabled")){
        select.val(10);
    }

    if( $(".js-date-delivery").val() === 'today' && select.find('option:enabled').length === 0
    ){

        Object.entries(select.find('option')).forEach(
            ([key, item]) => {
                if(key !== 'length' && key !== 'prevObject') {
                    select.find('option').eq(key).show().removeAttr("disabled");
                }
            }
        );
        $(".js-date-delivery").val('tomorrow');
    }
    return true;
}
