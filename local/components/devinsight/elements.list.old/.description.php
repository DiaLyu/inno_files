<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arComponentDescription = array(
    "NAME" => 'Список товаров', //Название компонента
    "DESCRIPTION" => '', //Описание
    "ICON" => "", //Иконка компонента для виз редактора
    "SORT" => 70, //индекс сортировки, задающий положение компонента в конечной ветки дерева
    "CACHE_PATH" => "Y",
    "PATH" => array( //расположение в дереве компонентов визуального редактора
        "ID" => "content", //Код ветки дерева "Контент"
        "CHILD" => array(
            "ID" => "news", //Код ветки дерева "Статьи и Новости" в ветке "Контент"
            "NAME" => GetMessage("T_IBLOCK_DESC_NEWS"),
            "SORT" => 10,
        ),
    ),
);
