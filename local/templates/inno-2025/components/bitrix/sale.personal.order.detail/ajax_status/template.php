<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<form action="" method="" class="order-status-form">
  <strong><?=GetMessage("T_ORDER")?></strong>
  <fieldset>
    <div class="form-row clearfix">
      <label><?=GetMessage("T_ID")?></label>
      <input type="text" class="input-field" id="id_field">
    </div>
    <div class="form-row clearfix">
      <label><?=GetMessage("T_STATUS")?></label>
      <input type="text" class="input-field" id="status_field" value="">
    </div>
  </fieldset>
</form>

<script>
	function checkStatus(){
		if($("#id_field").val().length > 0){
      var request = $.ajax({
        url: '<?=$this->GetFolder()?>/ajax.php',
        type: "POST",
        data: { ID: $("#id_field").val(), site_id: '<?=SITE_ID?>'},
        dataType: "html"
      });
      request.done(function(data){
        $("#status_field").val(data);
      });
    }else{
      $("#status_field").val("");
    }
	}
	$(document).ready(function (){
      var timeout;
      var last_content = $("#id_field").val();
      $("#id_field").keyup(function(){
        if($("#id_field").val() != last_content){
          $("#status_field").val("<?=GetMessage("T_LOADING")?>");
          clearTimeout(timeout);
          timeout = setTimeout('checkStatus()', 2000);
        }
        last_content = $("#id_field").val();
      });
      $("#id_field").change(function(){
        if($("#id_field").val() != last_content){
          $("#status_field").val("<?=GetMessage("T_LOADING")?>");
          clearTimeout(timeout);
          timeout = setTimeout('checkStatus()', 2000);
        }
        last_content = $("#id_field").val();
      });
  });
</script>