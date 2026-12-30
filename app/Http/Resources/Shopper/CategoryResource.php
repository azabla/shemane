<?php

namespace App\Http\Resources\Shopper;

class CategoryResource extends ShopperResource
{
    protected const FIELDS = [
        'id', 'name', 'slug', 'parent_category_id', 'description', 'image', 'meta_title', 'meta_description', 'created_at',
        'updated_at',
    ];
}
