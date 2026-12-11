<?

class CCustomReviewsOrder extends CBitrixComponent{

	public function __construct($component = null)
	{
		parent::__construct($component);
	}


	public function updateCounter($userId, $fcode){
		global $DB,$USER;

		$q = "SELECT ID FROM b_sale_order WHERE USER_ID = ".$userId." ORDER BY ID DESC LIMIT 1";
		$row = $DB->Query($q)->Fetch();
		$lastOrderId = $row['ID'];

		$user = new CUser;

		if(empty($lastOrderId)){
			$res = $user->Update($USER->GetID(), array($fcode => 0));
			return false;
		}

		$res = $user->Update($USER->GetID(), array($fcode => $lastOrderId));

		if(!$res){
			return false;
		}

		return $lastOrderId;
	}
}


?>
