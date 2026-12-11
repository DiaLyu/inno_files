<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$this->setFrameMode(true);
?>


<div class="modal fade" id="reviews-order" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form class="modal-content" method="POST">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Оставьте Ваше мнение</h4>
      </div>
      <div class="modal-body">
        <p>Уважаемый партнер!</p>
        <p>Ответьте, пожалуйста, на один вопрос: были ли ошибки с заказами за последнее время?</p>
	  	<div class="radio">
		    <input type="radio" name="reviews_order[answer]" id="radio-1" class="question-form-act" value="2">
		    <label for="radio-1" class="radio-label">Нет, ошибок не было</label>
		</div>
	  	<div class="radio">
		    <input type="radio" name="reviews_order[answer]" id="radio-2" class="question-form-act" value="1">
		    <label for="radio-2" class="radio-label">Да, ошибки были</label>
		</div>
      	<div class="question-form" style="display: none">
			<?foreach($arResult['QUESTIONS'] as $i => $item):?>
				<div class="form-group">
					<?=$item['NAME']?> <br>
					<?if($item['PROPERTIES']['TYPE']['VALUE_XML_ID'] == 'textarea'):?>
						<textarea name="questions[<?=$item['ID']?>]" class='form-control' cols="30" rows="2"></textarea>
					<?else:?>
						<div class="radio">
						    <input id="radio-<?=$i?>0" name="questions[<?=$item['ID']?>]" type="radio" value="0" checked>
						    <label for="radio-<?=$i?>0" class="radio-label">Нет</label>
						</div>
						<div class="radio">
						    <input id="radio-<?=$i?>1" name="questions[<?=$item['ID']?>]" type="radio" value="1">
						    <label for="radio-<?=$i?>1" class="radio-label">Да</label>
						</div>
					<?endif;?>
				</div>
			<?endforeach;?>

			<div class="form-group">
				Комментарий
				<textarea class="form-control" name="reviews_order[comment]" cols="30" rows="3"></textarea>
			</div>
      	</div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Отправить</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Закрыть</button>
      </div>
    </form>
  </div>
</div>
