<?php

namespace Sprint\Migration;


class site_property_new_year20261207101502 extends Version
{
    protected $author = "admin";

    protected $description = "";

    protected $moduleVersion = "4.13.1";

    public function up()
    {
        $helper = $this->getHelperManager();
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => '~allowed_components',
  'VALUE' => '',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => '~script_files',
  'VALUE' => 'php,php3,php4,php5,php6,phtml,pl,asp,aspx,cgi,dll,exe,ico,shtm,shtml,fcg,fcgi,fpl,asmx,pht,py,psp',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'allow_render_components',
  'VALUE' => 'N',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'ar_entities',
  'VALUE' => 'umlya,greek,other',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'archive_step_time',
  'VALUE' => '30',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'default_edit',
  'VALUE' => 'text',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'default_edit_groups',
  'VALUE' => '',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'different_set',
  'VALUE' => 'Y',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'editor_body_class',
  'VALUE' => '',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'editor_body_id',
  'VALUE' => '',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'google_map_api_key',
  'VALUE' => '',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'group_default_right',
  'VALUE' => 'D',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'group_default_task',
  'VALUE' => '32',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'hide_physical_struc',
  'VALUE' => '',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'htmleditor_fullscreen',
  'VALUE' => 'N',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'log_menu',
  'VALUE' => 'Y',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'log_page',
  'VALUE' => 'Y',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'ml_max_height',
  'VALUE' => '1920',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'ml_max_width',
  'VALUE' => '1920',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'ml_media_available_ext',
  'VALUE' => 'jpg,jpeg,gif,png,flv,mp4,wmv,wma,mp3,ppt,aac',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'ml_media_extentions',
  'VALUE' => 'jpg,jpeg,gif,png,flv,mp4,wmv,wma,mp3,ppt',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'ml_thumb_height',
  'VALUE' => '105',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'ml_thumb_width',
  'VALUE' => '140',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'ml_use_default',
  'VALUE' => '1',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'render_styles_in_classlist',
  'VALUE' => '',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'replace_new_lines',
  'VALUE' => 'Y',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'search_mask',
  'VALUE' => '*.php',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'search_max_open_file_size',
  'VALUE' => '1024',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'search_max_res_count',
  'VALUE' => '',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'search_time_step',
  'VALUE' => '5',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'show_inc_icons',
  'VALUE' => 'N',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'show_untitled_styles',
  'VALUE' => '',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'spell_check_first_client',
  'VALUE' => 'Y',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'stickers_use_hotkeys',
  'VALUE' => 'N',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'use_code_editor',
  'VALUE' => 'Y',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'use_custom_spell',
  'VALUE' => 'N',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'use_editor_3',
  'VALUE' => 'Y',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'use_lca',
  'VALUE' => 'N',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'use_medialib',
  'VALUE' => 'Y',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'use_pspell',
  'VALUE' => 'N',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'use_separeted_dics',
  'VALUE' => 'N',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'use_translit',
  'VALUE' => '1',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'use_translit_google',
  'VALUE' => '1',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'user_dics_path',
  'VALUE' => '/bitrix/modules/fileman/u_dics',
));
        $helper->Option()->saveOption(array (
  'MODULE_ID' => 'fileman',
  'NAME' => 'yandex_map_api_key',
  'VALUE' => '',
));
    }
}
