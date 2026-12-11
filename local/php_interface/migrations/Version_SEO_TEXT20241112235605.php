<?php

namespace Sprint\Migration;


class Version_SEO_TEXT20241112235605 extends Version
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
        $helper->UserTypeEntity()->saveUserTypeEntity(array (
  'ENTITY_ID' => 'IBLOCK_educationV2:educationCoursesV4_SECTION',
  'FIELD_NAME' => 'UF_EDUCATION_SEO_TEXT',
  'USER_TYPE_ID' => 'string',
  'XML_ID' => '',
  'SORT' => '100',
  'MULTIPLE' => 'N',
  'MANDATORY' => 'N',
  'SHOW_FILTER' => 'N',
  'SHOW_IN_LIST' => 'Y',
  'EDIT_IN_LIST' => 'Y',
  'IS_SEARCHABLE' => 'N',
  'SETTINGS' => 
  array (
    'SIZE' => 50,
    'ROWS' => 20,
    'REGEXP' => '',
    'MIN_LENGTH' => 0,
    'MAX_LENGTH' => 0,
    'DEFAULT_VALUE' => '',
  ),
  'EDIT_FORM_LABEL' => 
  array (
    'br' => '',
    'en' => 'SEO-text',
    'fr' => '',
    'la' => '',
    'pl' => '',
    'ru' => 'Сео-текст',
    'ua' => '',
  ),
  'LIST_COLUMN_LABEL' => 
  array (
    'br' => '',
    'en' => 'SEO-text',
    'fr' => '',
    'la' => '',
    'pl' => '',
    'ru' => 'Сео-текст',
    'ua' => '',
  ),
  'LIST_FILTER_LABEL' => 
  array (
    'br' => '',
    'en' => 'SEO-text',
    'fr' => '',
    'la' => '',
    'pl' => '',
    'ru' => 'Сео-текст',
    'ua' => '',
  ),
  'ERROR_MESSAGE' => 
  array (
    'br' => '',
    'en' => 'SEO-text',
    'fr' => '',
    'la' => '',
    'pl' => '',
    'ru' => 'Сео-текст',
    'ua' => '',
  ),
  'HELP_MESSAGE' => 
  array (
    'br' => '',
    'en' => 'SEO-text',
    'fr' => '',
    'la' => '',
    'pl' => '',
    'ru' => 'Сео-текст',
    'ua' => '',
  ),
));
    }

}
