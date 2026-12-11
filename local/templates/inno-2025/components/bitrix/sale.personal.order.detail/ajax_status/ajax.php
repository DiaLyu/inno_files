<?define("NOT_CHECK_PERMISSIONS", true);
if (isset($_POST["site_id"]))
	define("SITE_ID", $_POST["site_id"]);

require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
?>
<?$APPLICATION->IncludeComponent(
  "bitrix:sale.personal.order.detail",
  "ajax_only_status",
  Array(
    "PATH_TO_LIST" => "",
    "PATH_TO_CANCEL" => "",
    "PATH_TO_PAYMENT" => "payment.php",
    "ID" => intval($_REQUEST["ID"]),
    "SET_TITLE" => "Y",
    "PROP_1" => array(),
    "PROP_2" => array()
  )
);?>