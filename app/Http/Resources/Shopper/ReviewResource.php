<?php

namespace App\Http\Resources\Shopper;

class ReviewResource extends ShopperResource
{
    protected const FIELDS = [
        'id', 'product_id', 'comments', 'is_verified_purchase', 'helpful_votes', 'unhelpful_votes', 'created_at', 'updated_at',
    ];
}
