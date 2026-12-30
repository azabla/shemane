<?php

namespace App\Http\Resources\Shopper;

class OrderItemResource extends ShopperResource
{
    protected const FIELDS = [
        'id', 'order_id', 'product_id', 'product_variant_id', 'product_name', 'sku', 'variant_attributes', 'options', 'quantity',
        'price', 'download_link', 'download_expires_at', 'download_count', 'created_at', 'updated_at',
    ];
}
