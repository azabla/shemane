<?php

namespace App\Http\Resources\Shopper;

class CartItemResource extends ShopperResource
{
    protected const FIELDS = [
        'id', 'user_id', 'product_id', 'product_variant_id', 'options', 'quantity', 'price', 'created_at', 'updated_at',
    ];

    protected function relations(): array
    {
        return [
            'product' => ProductResource::make($this->whenLoaded('product')),
            'variant' => VariantResource::make($this->whenLoaded('variant')),
        ];
    }
}
