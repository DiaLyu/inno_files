<?php

namespace Invoice\Payment\Common;

class ITEM
{
    /**
     * @var string
     */
    public $name;
    /**
     * @var double
     */
    public $price;
    /**
     * @var double
     */
    public $resultPrice;
    /**
     * @var string
     */
    public $discount;
    /**
     * @var float
     */
    public $quantity;
}