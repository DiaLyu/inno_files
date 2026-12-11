<?php

namespace Inno\Main\DTO\Basket;

class Item
{
    public int $id;
    public int $product_id;
    public int $iblock_id;
    public string $name;
    public string $article;
    public string $skutext;
    public string $image;
    public array $price;
    public int $quantity;
    public bool $available;
    public int $maxquantity;
    public string $pageUrl;
    public bool $checked;
}