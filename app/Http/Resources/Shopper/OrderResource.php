<?php

namespace App\Http\Resources\Shopper;

class OrderResource extends ShopperResource
{
    protected const FIELDS = [
        'id', 'user_id', 'order_date', 'status', 'payment_status', 'shipping_status', 'payment_method', 'currency_code',
        'total_amount', 'shipping_cost', 'tax_amount', 'tax_lines', 'discount_amount', 'coupon_code', 'refund_total',
        'partially_refunded', 'fully_refunded', 'customer_email', 'shipping_name', 'shipping_address', 'shipping_city',
        'shipping_state', 'shipping_postal_code', 'shipping_method_id', 'shipping_carrier', 'shipping_service',
        'supplier_tracking_number', 'billing_country', 'vat_number', 'reverse_charge', 'recipient_name',
        'recipient_email', 'gift_message', 'created_at', 'updated_at',
    ];

    protected function relations(): array
    {
        return [
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'status_history' => OrderStatusHistoryResource::collection($this->whenLoaded('statusHistory')),
        ];
    }
}
