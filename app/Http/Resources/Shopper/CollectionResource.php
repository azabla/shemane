<?php

namespace App\Http\Resources\Shopper;

class CollectionResource extends ShopperResource
{
    protected const FIELDS = [
        'id', 'name', 'slug', 'description', 'price', 'created_at', 'updated_at',
    ];

    protected function relations(): array
    {
        return [
            'products' => ProductResource::collection($this->whenLoaded('products')),
        ];
    }
}
