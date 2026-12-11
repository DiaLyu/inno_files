$(document).ready(function() {
	var mh = 0;
	$(".bar").each(function () {
	   var h_block = parseInt($(this).height());
	   if(h_block > mh) {
	      mh = h_block;
	   };
	});
	$(".bar").height(mh);

	$(".bar").on('mouseover', function() {
		$(this).addClass('hover');
	});

	$(".bar").on('mouseout', function() {
		$(this).removeClass('hover');
	});
});