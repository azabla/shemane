<?php

namespace App\Http\Resources\Shopper;

class CustomerResource extends ShopperResource
{
    protected const FIELDS = [
        'id', 'user_id', 'first_name', 'last_name', 'email', 'phone_number', 'address', 'city', 'state', 'postal_code', 'created_at',
        'updated_at',
    ];
}
