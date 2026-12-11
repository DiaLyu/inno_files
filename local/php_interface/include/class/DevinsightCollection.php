<?

use Bitrix\Sale;

class DevinsightCollection{

	const min_sum_moscow = 10000;  // Минимальная сумма МСК
	const min_sum_mo = 20000;  // Минимальная сумма МО
	const min_sum_other = 20000;  // Для других регионов
	const moscow = 84;  // LOCATION_ID для Москва
	const mo = 2;  // Московская обл
	const zel = 4586; // Зеленоград
	const troick = 4587; // Троицк
	const scher = 4587; // Щербинка
	const moskovsky = 4589; // 	Московский
	const GROUP_ALWAYS_FREE_DELIVERY = 122;

    const overtime_delivery_id = 38; //id сверхсрочной доставки

	// Разделы
	public static $sections = array(
		'Cowellmedi' => 318,
		'BonArt (пьезоинструмент)' => 317
	);


	// Группы на которые не распространяется скидка
	public static $disableGroups = array(
		39, // 40% скидка для CWM
		17, // 30% скидка для CWM
		44, // Не получает бесплатную доставку
	);

	public $cache;

	private static $_instance = null;

	protected function __clone() {}
    static public function getInstance() {
        if(is_null(self::$_instance))
        {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

	/*public static function match($basketItem){
		$basketPropertyCollection = $basketItem->getPropertyCollection();
		$basketPropertyCollection->getPropertyValues();

		foreach($basketPropertyCollection as $propertyItem){
			if ($propertyItem->getField('CODE') == 'brand' && in_array($propertyItem->getField('VALUE'), self::$sections)) {
		    	return true;
		    }
		}
	    return false;
	}*/

	public static function allowDeliveryID($deliveryId)
    {
        return true;
    }

	public static function setCurrentDeliveryId($deliveryId)
    {
        $_SESSION['CUR_DELI_ID'] = $deliveryId;
    }

    public static function getCurrentDeliveryId()
    {
        return $_SESSION['CUR_DELI_ID'];
    }

	public static function match($basketId){
		$res = CSaleBasket::GetPropsList(array(), array('CODE' => 'brand', 'VALUE' => self::$sections, 'BASKET_ID' => $basketId));
		$item = $res->Fetch();
		return $res->SelectedRowsCount();
	}

	public static function getQty(){
		if(self::isInited()){
			return self::getInstance()->cache['quantity'];
		}
	}

    public function pref($val, $admin = false){
        global $USER;
        if($USER->IsAdmin() || $admin){
            echo '<pre style="background: #333;
                    text-align: left;
                    color: #fff;
                    font-size: 11px;
                    padding: 20px;
                    max-height: 500px;
                    overflow: auto">';
            print_r($val);
            echo '</pre>';
        }
    }

	public static function getWeight(){
		if(self::isInited()){
			return self::getInstance()->cache['weight'];
		}
	}

	public static function getSum(){
		if(self::isInited()){
			return self::getInstance()->cache['sum'];
		}
	}

	public static function getBrandName($id){
		return array_search($id, self::$sections);
	}

	public static function getBrandsName(){
		return implode(", ", array_keys(self::$sections));
	}

	public static function isActive($locationId, $deliveryId = false){
		global $USER;

		$userGroups = CUser::GetUserGroup($USER->GetID());
		if(array_intersect($userGroups, self::$disableGroups)){
			return false;
		}

		if(self::isInited()){
			$location = CSaleLocation::GetByID($locationId);
            if(in_array(self::GROUP_ALWAYS_FREE_DELIVERY, $userGroups)){
                return true;
            }
			else if($location['CITY_ID'] == self::moscow && self::getSum() > self::min_sum_moscow){
				return true;
			}
			else if($location['REGION_ID'] == self::mo && self::getSum() > self::min_sum_moscow){
				return true;
			}
			else if(self::getSum() > self::min_sum_other){
				return true;
			}
		}

		return false;
	}

	public static function isFullCollection(){
		if(self::isInited()){
			return self::getInstance()->cache['full_collection'];
		}
	}

	public static function isInited(){
		return self::init();
	}

	public static function init(){
		// Сумму артикулов cowellmedi и других избранных групп в заказах
		if(self::getInstance()->cache['inited']){
			return true;
		}

		global $USER;
		CModule::IncludeModule('catalog');

		$ids = array();
		$weight = 0;
		$qty = 0;
		$sum = 0;

		$basketItems = self::getCalculatedBasket();

		self::getInstance()->cache['full_collection'] = true; // Говорит о том, что весь заказ состоит из избранных товаров

		foreach($basketItems as $basketItem){
			if(self::match($basketItem['ID'])){
				$ids[] = $basketItem['ID'];
				$qty += $basketItem['QUANTITY'];
				$weight += $basketItem['WEIGHT'] * $basketItem['QUANTITY'];
				$sum += $basketItem['PRICE'] * $basketItem['QUANTITY'];
			}
			else{
				self::getInstance()->cache['full_collection'] = false;
			}
		}

		self::getInstance()->cache['ids'] = $ids;
		self::getInstance()->cache['weight'] = $weight / 1000;
		self::getInstance()->cache['quantity'] = $qty;
		self::getInstance()->cache['sum'] = $sum;
		self::getInstance()->cache['inited'] = true;

		return true;
	}

	public static function getCalculatedBasket(){
		$fuserId = CSaleBasket::GetBasketUserID();

		$dbBasketItems = CSaleBasket::GetList(
		   array("ID" => "ASC"),
		   array(
		       "FUSER_ID" => $fuserId,
		       "LID" => SITE_ID,
		       "ORDER_ID" => "NULL",
		       "DELAY"=>"N"
		   ),
		   false,
		   false,
		   array(
		       "ID", "NAME", "CALLBACK_FUNC", "MODULE", "PRODUCT_ID", "PRODUCT_PRICE_ID", "QUANTITY", "DELAY", "CAN_BUY",
		       "PRICE", "WEIGHT", "DETAIL_PAGE_URL", "NOTES", "CURRENCY", "VAT_RATE", "CATALOG_XML_ID",
		       "PRODUCT_XML_ID", "SUBSCRIBE", "DISCOUNT_PRICE", "PRODUCT_PROVIDER_CLASS", "TYPE", "SET_PARENT_ID"
		   )
		);

		$allSum = 0;
		$allWeight = 0;
		$arResult = array();

		while ($arBasketItems = $dbBasketItems->Fetch())
		{
		   $allSum += ($arBasketItems["PRICE"] * $arBasketItems["QUANTITY"]);
		   $allWeight += ($arBasketItems["WEIGHT"] * $arBasketItems["QUANTITY"]);
		   $arResult[] = $arBasketItems;
		}

		$arOrder = array(
		   'SITE_ID' => SITE_ID,
		   'USER_ID' => $GLOBALS["USER"]->GetID(),
		   'ORDER_PRICE' => $allSum, // сумма всей корзины
		   'ORDER_WEIGHT' => $allWeight, // вес всей корзины
		   'BASKET_ITEMS' => $arResult // товары сами
		);

		$arOptions = array(
		   'COUNT_DISCOUNT_4_ALL_QUANTITY' => "Y",
		);

		$arErrors = array();
		CSaleDiscount::DoProcessOrder($arOrder, $arOptions, $arErrors);

		return $arOrder['BASKET_ITEMS'];
	}
}
