<?php

namespace Invoice\Payment;
use Invoice\Payment\Common\REFUND_INFO;

class CREATE_REFUND
{
    /**
     * @var string
     */
    public $id;
    /**
     * @var REFUND_INFO
     */
    public $refund;
    /**
     * @var array(ITEM)
     */
    public $receipt;

}