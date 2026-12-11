var jshover = function() {
	var horizontalMultilevelMenu = document.getElementById("horizontal-multilevel-menu");
	if(horizontalMultilevelMenu){
		var sfEls = horizontalMultilevelMenu.getElementsByTagName("li");
		for (var i=0; i<sfEls.length; i++) 
		{
			sfEls[i].onmouseover=function()
			{
				this.className+=" jshover";
			}
			sfEls[i].onmouseout=function() 
			{
				this.className=this.className.replace(new RegExp(" jshover\\b"), "");
			}
		}
	}
}

if (window.attachEvent) 
	window.attachEvent("onload", jshover);

document.addEventListener("DOMContentLoaded", function () {
	document.addEventListener("click", (e) => {
		var target = e.target

		var el = target.closest('.menu--show-more')
		if(!!el){
			var parent = el.closest('.is--parent')

			if(!!parent){
				if(parent.classList.contains('--opened')){
					parent.classList.remove('--opened')
					el.textContent = 'Показать все'
				}else{
					parent.classList.add('--opened')
					el.textContent = 'Скрыть лишнее'
				}
			}
		}

	});

});