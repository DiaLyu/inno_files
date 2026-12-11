<?if(!empty($arResult['MSG']['ID']) && $_SESSION['WELCOME'] != $arResult['MSG']['ID'] ):?>
	<?/**/?><div class="modal fade" id="welcome" tabindex="-1" role="dialog" style="top: 10%;">
	  <div class="modal-dialog" role="document">
	    <div class="modal-content">
			<div class="modal-header">
<!--			  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>-->
			  <h3 class="modal-title" style="    font-size: 20px;text-align: center;">
				<?=$arResult['MSG']['NAME'];?>
				</h3>
			</div>
			<div class="modal-body">
				<div style="    font-size: 15px; line-height: 25px;">
					<?=$arResult['MSG']['PREVIEW_TEXT'];?>
				</div>
			</div>
			<div class="modal-footer">
			  <button type="button" class="btn btn-default" data-dismiss="modal">Закрыть</button>
			</div>
	    </div>
	  </div>
	</div>

	<script>
		/*$(document).ready(function(){
			var text = "<?=str_replace("\r\n", "", $arResult['MSG']['PREVIEW_TEXT']);?>";
			$.alert({
			    title: '<?=$arResult['MSG']['NAME'];?>',
			    content: text,
			    cancel: function() {
		            text:'Закрыть'
		        },
			});
		})	*/
		$('#welcome').modal();
		$('.modal-backdrop').fireworks();
	</script>
	<?$_SESSION['WELCOME'] = $arResult['MSG']['ID']?>
<?endif?>
