<?
if(!empty($arResult['MSG']['ID']) && $_SESSION['WELCOME'] != $arResult['MSG']['ID']):?>
    <div class="modal fade" id="welcome" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">
                        <?=$arResult['MSG']['NAME'];?>
                    </h4>
                </div>
                <div class="modal-body">
                    <div style="text-align: justify; line-height: 25px;">
                        <?=$arResult['MSG']['PREVIEW_TEXT'];?>
                    </div>
                    <a id="read-more" style="display: none;">Читать далее...</a>
                    <a id="read-more-hide" style="display: none">Свернуть</a>
                </div>
                <div class="modal-footer">
                    <input type="checkbox" class="no-more-show__input" name="delete-modal" id="js-delete-modal" data-id="<?=$arResult['MSG']['ID']?>"><label class="no-more-show" for="js-delete-modal">Больше не показывать</label>
                    <button type="button" class="btn btn-orange" data-bs-dismiss="modal" aria-label="Close"><?=(!empty($arResult['MSG']['DETAIL_TEXT'])?$arResult['MSG']['DETAIL_TEXT']:'Закрыть')?></button>
                </div>
            </div>
        </div>
    </div>
    <script>
        var myModal = new bootstrap.Modal(document.getElementById('welcome'), {
            keyboard: false,
            backdrop: 'static',
        })
        myModal.show();
        $('#welcome').on('hide.bs.modal', function() {
            console.log($("#js-delete-modal").prop("checked"));
            if($("#js-delete-modal").prop("checked") === true) {
                const modal_id = $("#js-delete-modal").attr("data-id");
                document.cookie = "DELETE_MODAL_ID_"+modal_id+"=YES; path=/; expires=Tue, 19 Jan 2038 03:14:07 GMT";
            }
        })

        $(document).ready(function(){
            if ($('#desc_additional').length > 0){
                $('#read-more').css('display', 'block');
            }
        });

        $('#read-more').on('click', function(){
            $('#desc_additional').css('display', 'block');
            $('#read-more').css('display', 'none');
            $('#read-more-hide').css('display', 'block');
        });

        $('#read-more-hide').on('click', function(){
            $('#desc_additional').css('display', 'none');
            $('#read-more').css('display', 'block');
            $('#read-more-hide').css('display', 'none');
        });


    </script>
    <?$_SESSION['WELCOME_TIME'] = time();?>
    <?$_SESSION['WELCOME'] = $arResult['MSG']['ID'];?>
<?endif?>

