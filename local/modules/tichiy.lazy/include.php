<?php
$arClasses  =  array (
    'Tichiy\Lazy\Helpers\Img' => 'lib/Helpers/Img.php',
    'Tichiy\Lazy\Helpers\Str' => 'lib/Helpers/Str.php',
    'Tichiy\Lazy\Helpers\Option' => 'lib/Helpers/Option.php',
);

\CModule::AddAutoloadClasses( "tichiy.lazy" ,  $arClasses );