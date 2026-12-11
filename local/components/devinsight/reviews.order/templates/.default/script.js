$(document).ready(function(){
	$('#reviews-order').modal('show');

	$('.question-form-act').on('change',function(){
		var t = 500;

		if($(this).val() == 1){
			$('.question-form').fadeIn(t);
		}
		else{
			$('.question-form').fadeOut(t);
		}
	});
});