<?php

namespace App\Http\Resources\Shopper;

class ReturnRequestItemResource extends ShopperResource
{
    protected const FIELDS = [
        'id', 'return_request_id', 'order_item_id', 'quantity', 'condition', 'created_at', 'updated_at',
    ];
}
