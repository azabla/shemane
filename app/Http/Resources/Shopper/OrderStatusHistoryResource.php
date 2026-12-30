<?php

namespace App\Http\Resources\Shopper;

class OrderStatusHistoryResource extends ShopperResource
{
    protected const FIELDS = [
        'id', 'order_id', 'from_status', 'to_status', 'created_at', 'updated_at',
    ];
}
