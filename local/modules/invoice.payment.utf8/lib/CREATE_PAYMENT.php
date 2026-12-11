<?php

namespace Invoice\Payment;
use Invoice\Payment\Common\ORDER;
use Invoice\Payment\Common\SETTINGS;

class CREATE_PAYMENT
{
    /**
     * @var ORDER
     */
    public $order;
    /**
     * @var SETTINGS
     */
    public $settings;
    /**
     * @var array
     */
    public $custom_parameters;
    /**
     * @var array(ITEM)
     */
    public $receipt;

    public $mail;
    public $phone;
}