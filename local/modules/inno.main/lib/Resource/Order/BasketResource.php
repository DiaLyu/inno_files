<?php

namespace Inno\Main\Resource\Order;

use Inno\Main\DTO\Basket\Basket;

class BasketResource
{
    public static function build(Basket $basketDTO): array
    {
        $items = [];
        $totalCount = 0;
        foreach ($basketDTO->items as $item) {
            if ($item->checked) {
                $basePrice = (float)($item->price['base']);
                $discountPrice = (float)($item->price['discount']);
                $totalCount += $item->quantity;
                if ($basePrice > $discountPrice && $basePrice > 0) {
                    $basketPercentDiscount = roundEx(($discountPrice / $basePrice - 1) * -100, 0);
                } else {
                    $basketPercentDiscount = 0;
                }

                $total = [
                    'base' => $basePrice,
                    'currency' => $basketDTO->total['currency'],
                ];

                if ($discountPrice > 0) {
                    $total['discount'] = $discountPrice;
                    $total['percent'] = $basketPercentDiscount;
                }

                if ((float)$item->price['price'] < (float)$item->price['basePrice']) {
                    $item->price['base'] = $item->price['basePrice'];
                    $item->price['discount'] = $item->price['price'];
                } else {
                    $item->price['base'] = $item->price['price'];
                    $item->price['discount'] = 0;
                }

                $items[] = [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'iblock_id' => $item->iblock_id,
                    'name' => $item->name,
                    'article' => $item->article,
                    'skutext' => $item->skutext,
                    'image' => $item->image,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'total' => $total,
                    'available' => $item->available,
                    'pageUrl' => $item->pageUrl
                ];
            }
        }

        $total = [
            'percent' => 0,
            'currency' => $basketDTO->total['currency']
        ];

        $totalBasePrice = 0;
        $totalDiscountPrice = 0;
        foreach ($items as $item) {
            $totalBasePrice += (float)($item['total']['base']);
            if ($item['total']['discount'] > 0) {
                $totalDiscountPrice += (float)($item['total']['discount']);
            } else {
                $totalDiscountPrice += (float)($item['total']['base']);
            }
        }
        $total['base'] = $totalBasePrice;
        $total['discount'] = $totalDiscountPrice;
        if ($totalBasePrice > $totalDiscountPrice) {
            $total['percent'] = roundEx(($totalDiscountPrice / $totalBasePrice - 1) * -100, 0);
        }

        return [
            'items' => $items,
            'total' => $total,
            'totalCount' => $totalCount
        ];
    }
}