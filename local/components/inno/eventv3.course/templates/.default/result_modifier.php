<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$otherCourses = \Inno\Main\Repository\Course::getInstance()->getAllExcludeCurrent($arResult['COURSE']['ID']);

$arResult['OTHER_COURSES'] = $otherCourses['courses'];