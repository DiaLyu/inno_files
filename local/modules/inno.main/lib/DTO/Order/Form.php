<?php

namespace Inno\Main\DTO\Order;

class Form
{
    public string $type;
    public int $addressId;
    public array $address;
    public array $delivery;
    public array $payments;
    public array $basket;
}