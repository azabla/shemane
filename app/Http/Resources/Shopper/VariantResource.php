<?php

namespace App\Http\Resources\Shopper;

class VariantResource extends ShopperResource
{
    protected const FIELDS = [
        'id', 'product_id', 'attribute_values', 'sku', 'price', 'track_inventory', 'inventory_count', 'is_active', 'position',
        'created_at', 'updated_at',
    ];
}
