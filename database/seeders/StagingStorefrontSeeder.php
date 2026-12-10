<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ShippingMethod;
use App\Models\Store;
use App\Services\StoreContext;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StagingStorefrontSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('staging') || DB::connection()->getDriverName() !== 'mysql') {
            throw new RuntimeException('The storefront fixture requires the staging environment and a MySQL database.');
        }

        $store = Store::mainSite();
        if ($store?->name !== 'Shemane Staging' || $store->currency_code !== 'USD' || Store::count() !== 1) {
            throw new RuntimeException('Migrate an isolated staging database with APP_NAME="Shemane Staging", its channel hostname as APP_URL, and USD currency.');
        }

        StoreContext::writingTo($store->id, function () use ($store): void {
            DB::transaction(function () use ($store): void {
                $category = ProductCategory::where('store_id', $store->id)->firstOrCreate(
                    ['slug' => 'staging-samples'],
                    ['name' => 'Staging Samples'],
                );

                // Repeat runs keep the existing stock and any orders that used it.
                $product = Product::where('store_id', $store->id)->firstOrCreate(
                    ['slug' => 'test-stock-001'],
                    [
                        'sku' => 'TEST-STOCK-001',
                        'name' => 'TEST — Stocked Sample',
                        'description' => 'Synthetic product for the staging purchase rehearsal.',
                        'category_id' => $category->id,
                        'price' => '20.00',
                        'is_featured' => true,
                        'track_inventory' => true,
                        'inventory_count' => 1,
                        'tax_status' => false,
                    ],
                );

                if ($product->sku !== 'TEST-STOCK-001') {
                    throw new RuntimeException('The staging product slug already belongs to another SKU.');
                }

                ShippingMethod::where('store_id', $store->id)->firstOrCreate(
                    ['name' => 'TEST — Flat Shipping'],
                    ['base_rate' => 5, 'weight_rate' => 0, 'is_active' => true],
                );
            });
        });
    }
}
