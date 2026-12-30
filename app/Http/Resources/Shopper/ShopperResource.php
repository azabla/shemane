<?php

namespace App\Http\Resources\Shopper;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;

/** What a shopper may read of a model: the listed attributes, under their column names, and nothing else. */
abstract class ShopperResource extends JsonResource
{
    protected const FIELDS = [];

    public function toArray(Request $request): array
    {
        return Arr::only($this->resource->attributesToArray(), static::FIELDS) + $this->relations();
    }

    /** @return array<string, mixed> */
    protected function relations(): array
    {
        return [];
    }
}
