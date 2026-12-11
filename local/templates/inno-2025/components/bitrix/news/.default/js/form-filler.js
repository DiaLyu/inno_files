/*$(function(){

	var formFiller = {
		fill: function($form){
			if(!$form) {
				console.log("Обязателен парамет $form");
				return false;
			}

			var $inputs = $form.find("input");

			$inputs.each(function(i, el){
				var type = $(el).attr("type");
				var name = $(el).attr("name");

				switch (type){
					case "text":
						console.log(name.search("email"));
				}
			});

		}
	}

	conosle.log(formFiller);

});*/