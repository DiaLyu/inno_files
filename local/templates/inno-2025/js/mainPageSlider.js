$(function () {
	window.swiper = new Swiper('.represent__slider .swiper-main-slider', {
		// Optional parameters
		direction: 'horizontal',
		loop: true,

		// If we need pagination
		pagination: {
			el: '.swiper-pagination-main-slider',
			clickable:true
		},
		autoplay: {
			delay: 10000,
		}

	});
	window.swiperMobile = new Swiper('.represent__slider-mobile .swiper-main-slider', {
		// Optional parameters
		direction: 'horizontal',
		loop: true,

		// If we need pagination
		pagination: {
			el: '.swiper-pagination-main-slider-mobile',
			clickable:true
		},

		autoplay: {
			delay: 10000,
		}

	});
});