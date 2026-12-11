<?define("NEED_AUTH", true);?>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Документы");
$APPLICATION->SetPageProperty("catalog_dropdown_class", "hidden");


global $USER;
$arResult = array();
$db_sales = CSaleOrder::GetList(array("ID" => "DESC"), Array("USER_ID" => $USER->GetID()));
while ($ar_sales = $db_sales->Fetch())
{

	if($_GET['order'] == $ar_sales['ID'] && $_GET['file']){
		$document = $_SERVER["DOCUMENT_ROOT"].'/documents/'.(int)$_GET['order'].'/'.$_GET['file'];
		\Rest\Helper\File::fileForceDownload($document);
	}

	$dir = $_SERVER["DOCUMENT_ROOT"].'/documents/'.$ar_sales['ID'].'/';
	$dh  = scandir($dir);
	foreach ($dh as $key => $value) {
		if(is_file($dir.$value)){
			$arResult[$ar_sales['ID']][] = $value;
		}
	}
}
?>
<div class="documents_list">
	<?foreach($arResult as $key => $items):?>
		<div>
			<p>Заказ №<?=$key?></p>
			<ul>
				<?foreach($items as $item):?>
					<li><a href="?order=<?=$key?>&file=<?=$item?>" target="_blank"><?=$item?></a></li>	
				<?endforeach?>
			</ul>
		</div>
	<?endforeach?>
	<?if(empty($arResult)):?>
		<br>
		<br>
		<h2 class="text-center">В настоящий момент, документы по Вашим заказам отсутствуют.</h2>
	<?endif?>
</div>


<style>
	.documents_list p{
		font-size: 22px;
	}
	.documents_list li{
		font-size: 16px;
		margin-bottom: 10px;
	}
	.documents_list div{
		margin: 15px 0px;
		border-bottom: solid 1px #ccc;
	}
	.documents_list div:last-child{
		border-bottom:0px;
	}
</style>
<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>