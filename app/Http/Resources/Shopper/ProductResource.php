<?php

namespace App\Http\Resources\Shopper;

use App\Models\ProductOptionGroup;

class ProductResource extends ShopperResource
{
    protected const FIELDS = [
        'id', 'name', 'slug', 'sku', 'price', 'sale_price', 'pricing_type', 'suggested_price', 'minimum_price', 'track_inventory',
        'inventory_count', 'variant_attributes', 'weight', 'description', 'short_description', 'category_id', 'status',
        'is_featured', 'featured_image', 'meta_title', 'meta_description', 'is_downloadable', 'has_variants',
        'price_range', 'created_at', 'updated_at',
    ];

    protected function relations(): array
    {
        return [
            'category' => CategoryResource::make($this->whenLoaded('category')),
            'images' => $this->whenLoaded('images'),
            'tags' => $this->whenLoaded('tags', fn () => $this->tags->map->only(['id', 'name'])),
            'variants' => VariantResource::collection($this->whenLoaded('variants')),
            'option_groups' => $this->whenLoaded('optionGroups', fn () => $this->optionGroups->map(fn (ProductOptionGroup $group) => [
                ...$group->only(['id', 'name', 'min_select', 'max_select']),
                'choices' => $group->choices->map->only(['id', 'name', 'price_adjustment', 'is_default', 'is_available', 'position']),
            ])),
            'review' => ReviewResource::collection($this->whenLoaded('review', fn () => $this->review->where('approved', true)->values())),
            'rating' => RatingResource::collection($this->whenLoaded('rating')),
            'pivot' => $this->whenPivotLoaded('collection_items', fn () => ['quantity' => $this->pivot->quantity]),
        ];
    }
}
