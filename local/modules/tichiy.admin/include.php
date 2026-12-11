<?php
$arClasses  =  array (
    'Tichiy\Admin\Helpers\Str' => 'lib/Helpers/Str.php',
    'Tichiy\Admin\Helpers\Option' => 'lib/Helpers/Option.php',
);

\CModule::AddAutoloadClasses( "tichiy.admin" ,  $arClasses );