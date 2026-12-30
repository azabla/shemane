<?php

namespace App\Http\Resources\Shopper;

class ReturnRequestResource extends ShopperResource
{
    protected const FIELDS = [
        'id', 'order_id', 'customer_id', 'rma_number', 'reason', 'description', 'status', 'return_method', 'tracking_number',
        'approved_at', 'received_at', 'created_at', 'updated_at',
    ];

    protected function relations(): array
    {
        return [
            'items' => ReturnRequestItemResource::collection($this->whenLoaded('items')),
            'order' => OrderResource::make($this->whenLoaded('order')),
        ];
    }
}
