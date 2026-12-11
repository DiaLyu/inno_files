$(function () {	
	window.swiper3 = new Swiper('.swiper-special-quadro', {
		//direction: 'horizontal',
		cssMode: true,
		loop: true,
		slidesPerView: 1,
		spaceBetween: 20,
		// Responsive breakpoints
		breakpoints: {
			// when window width is >= 320px
			320: {
				slidesPerView: 1,
				spaceBetween: 20
			},
			// when window width is >= 480px
			380: {
				slidesPerView: 2,
				spaceBetween: 30
			},
			// when window width is >= 640px
			800: {
				slidesPerView: 3,
				spaceBetween: 40
			},
			// when window width is >= 640px
			1158: {
				slidesPerView: 4,
				spaceBetween: 40
			}
		},

		pagination: {
			el: '.swiper-pagination-special-quadro',
			clickable: true
		},
		navigation: {
			nextEl: '#special-next',
			prevEl: '#special-prev',
		}
	});

	console.log(document.querySelectorAll('.swiper-special-quadro .swiper-slide'))

	/*
	window.swiper4 = new Swiper('.swiper-special-tetra', {
		direction: 'horizontal',
		loop: true,

		setWrapperSize: true,

		pagination: {
			el: '.swiper-pagination-special-tetra',
			clickable: true
		}
	});
	*/
	$('.advantages-row .advantages .advantage').click(function() {
		const el = $(this);
		if(el.hasClass('active')) {
			el.removeClass('active');
		}
		else {
			$('.advantages-row .advantages .advantage').removeClass('active');
			el.addClass('active');
		}
	});
});