<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");
?>
<script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU&apikey=95a24f42-05a3-40e2-8326-378430df8ed7" type="text/javascript"></script>

<?$APPLICATION->IncludeComponent(
	"ws:sale.personal.profile",
	"",
	Array(
		"PER_PAGE" => "20",
		"SEF_FOLDER" => "/personal/profile/",
		"SEF_MODE" => "Y",
		"SEF_URL_TEMPLATES" => Array("edit"=>"edit/#ID#/","list"=>"index.php"),
		"SET_TITLE" => "Y",
		"USE_AJAX_LOCATIONS" => "Y"
	)
);?>

<script>
	var suggestView;
	ymaps.ready(init);

	function init() {
		// Подключаем поисковые подсказки к полю ввода.
		setTimeout(suggest,1000);
	}

    function suggest(){
        //debugger;
        //console.log("suggest ex");

        let fromInput = $('#ORDER_PROP_22');
        let fromSelector = "ORDER_PROP_22";
        let citySelector = "INPUT[name=ORDER_PROP_18]";
        if(fromInput.length == 0) {
            fromInput = $('#ORDER_PROP_30');
            fromSelector = 'ORDER_PROP_30';
            citySelector = "INPUT[name=ORDER_PROP_6]";
        }
        console.log(fromSelector,citySelector);
        var suggestView = new ymaps.SuggestView(fromSelector, {
            provider: {
                suggest:(function(request, options){

                    let city = $(citySelector).parent().find(".bx-ui-sls-fake").attr('title');
                    // Уберем из запроса район
                    if(city == undefined){
                        city = '';
                    }
                    let cityTmp = city.split(", ");
                    let cityTmpStr = '';
                    if(typeof(cityTmp) == 'object' && cityTmp.length > 0){
                        cityTmp.forEach((name) => {
                            if(name.indexOf('район') === -1){
                                cityTmpStr += name + " ";
                            }
                        });
                        city = cityTmpStr;
                    }

                    console.log("city="+city);
                    return ymaps.suggest(city + " " + request);

                })

            }
        });

        suggestView.state.events.add('change', function () {
            return false;
        });

    }

</script>
<style>
	.dropdown-item{
		text-align:left !important;
	}
	TD YMAPS{
		text-align:left !important;
	}
	TD.form-row{
		position:relative;
	}
</style>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
