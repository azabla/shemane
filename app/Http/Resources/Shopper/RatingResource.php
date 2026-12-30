<?php

namespace App\Http\Resources\Shopper;

class RatingResource extends ShopperResource
{
    protected const FIELDS = [
        'id', 'product_id', 'rating', 'overall_rating', 'quality_rating', 'value_rating', 'price_rating', 'created_at',
        'updated_at',
    ];
}
