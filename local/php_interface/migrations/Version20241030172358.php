<?php

namespace Sprint\Migration;


class Version20241030172358 extends Version
{
    protected $author = "admin";

    protected $description = "";

    protected $moduleVersion = "4.13.1";

    /**
     * @throws Exceptions\HelperException
     * @return bool|void
     */
    public function up()
    {
        $helper = $this->getHelperManager();
        $iblockId = $helper->Iblock()->getIblockIdIfExists('educationLectors', 'educationV2');
        $helper->Iblock()->saveProperty($iblockId, array (
  'NAME' => 'Скрыть страницу лектора',
  'ACTIVE' => 'Y',
  'SORT' => '500',
  'CODE' => 'LECTOR_IS_HIDE',
  'DEFAULT_VALUE' => '',
  'PROPERTY_TYPE' => 'L',
  'ROW_COUNT' => '1',
  'COL_COUNT' => '30',
  'LIST_TYPE' => 'C',
  'MULTIPLE' => 'N',
  'XML_ID' => NULL,
  'FILE_TYPE' => '',
  'MULTIPLE_CNT' => '5',
  'LINK_IBLOCK_ID' => '0',
  'WITH_DESCRIPTION' => 'N',
  'SEARCHABLE' => 'N',
  'FILTRABLE' => 'Y',
  'IS_REQUIRED' => 'Y',
  'VERSION' => '2',
  'USER_TYPE' => NULL,
  'USER_TYPE_SETTINGS' => 'a:0:{}',
  'HINT' => '',
  'VALUES' => 
  array (
    0 => 
    array (
      'VALUE' => 'Да',
      'DEF' => 'N',
      'SORT' => '500',
      'XML_ID' => 'Y',
    ),
    1 => 
    array (
      'VALUE' => 'Нет',
      'DEF' => 'Y',
      'SORT' => '500',
      'XML_ID' => 'N',
    ),
  ),
));
    
    }
}
