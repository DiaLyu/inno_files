$(function () {
	window.swiper1 = new Swiper('.swiper.swiper-outer', {
		// Optional parameters
		direction: 'horizontal',
		loop: true,

		// If we need pagination
		pagination: {
			el: '.swiper-pagination-events1', 
			clickable:true
		},

		slidesPerView: 1,
		//roundLengths: true,
		setWrapperSize: true,
		autoplay: {
			delay: 10000,
		},

	});

	const events = $('.events__wrapper-white > div');

	for (let i = 0; i < events.length; i++) {
		if (events.eq(i).find(':first-child').height() < 56){
			events.eq(i).css('height', 'auto');
		}
	}
});

function calculateLineHeight (element) {

	var lineHeight = parseInt(getStyle(element, 'line-height'), 10);
	var clone;
	var singleLineHeight;
	var doubleLineHeight;

	if (isNaN(lineHeight)) {
		clone = element.cloneNode();
		clone.innerHTML = '<br>';
		element.appendChild(clone);
		singleLineHeight = clone.offsetHeight;
		clone.innerHTML = '<br><br>';
		doubleLineHeight = clone.offsetHeight;
		element.removeChild(clone);
		lineHeight = doubleLineHeight - singleLineHeight;
	}

	return lineHeight;
}