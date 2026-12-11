<?if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();?>
<?
  if ($arParams['SILENT'] == 'Y') return;
  
  $cnt = 1;
  $i = 0;
  ?>
<input type="hidden" class="c_to_date" id="<?=$arParams['INPUT_NAME_FINISH']?>" name="<?=$arParams['INPUT_NAME_FINISH']?>" value="<?=$arParams['INPUT_VALUE_FINISH']?>" />
<input type="text" class="c_from_date" id="<?=$arParams['INPUT_NAME']?>" name="<?=$arParams['INPUT_NAME']?>" value="<?=$arParams['INPUT_VALUE']?>" <?=(Array_Key_Exists("~INPUT_ADDITIONAL_ATTR", $arParams)) ? $arParams["~INPUT_ADDITIONAL_ATTR"] : ""?>/>
<img src="/bitrix/js/main/core/images/calendar-icon.gif" alt="<?=GetMessage('calend_title')?>" class="calendar-icon" onclick="BX.calendar({node:this, field:'<?=htmlspecialcharsbx(CUtil::JSEscape($arParams['INPUT_NAME']))?>', form: '<?if ($arParams['FORM_NAME'] != ''){echo htmlspecialcharsbx(CUtil::JSEscape($arParams['FORM_NAME']));}?>', bTime: <?=$arParams['SHOW_TIME'] == 'Y' ? 'true' : 'false'?>, currentTime: '<?=(time()+date("Z")+CTimeZone::GetOffset())?>', bHideTime: <?=$arParams['HIDE_TIMEBAR'] == 'Y' ? 'true' : 'false'?>});" onmouseover="BX.addClass(this, 'calendar-icon-hover');" onmouseout="BX.removeClass(this, 'calendar-icon-hover');" border="0"/>
<script type="text/javascript">
  $(document).ready(function() {
    $(".c_from_date").change(function (){
      $(".c_to_date").val($(this).val());
    });
  });
</script>