<?php

namespace Tests\Feature\Filament;

use App\Filament\App\Resources\Products\Pages\CreateProduct;
use App\Filament\App\Resources\Products\ProductResource;
use App\Models\ProductCategory;
use App\Models\Store;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * ProductCategory has no /app resource, so Filament's team scope never reaches
 * the product form's category options; the store scope is their only filter.
 */
class ProductFormCategoryTenancyTest extends TestCase
{
    use RefreshDatabase;

    private function category(Store $store, string $name): void
    {
        ProductCategory::forceCreate([
            'name' => $name,
            'slug' => strtolower($name),
            'store_id' => $store->id,
            'team_id' => $store->team_id,
        ]);
    }

    private function loadCategoryOptionsAs(Team $team): Testable
    {
        // Over HTTP, so Filament's tenancy middleware runs. Authorization is
        // opened up to isolate the scoping from Shield's permission layer.
        Gate::before(fn () => true);
        $user = User::factory()->create(['current_team_id' => $team->id]);
        $team->users()->attach($user, ['role' => 'admin']);
        $this->actingAs($user);

        $this->get(ProductResource::getUrl('create', tenant: $team, panel: 'app'))->assertOk();

        // The searchable select loads its options when the dropdown opens.
        return Livewire::test(CreateProduct::class)
            ->call('callSchemaComponentMethod', 'form.category_id', 'getOptionsForJs');
    }

    private function otherMerchant(): Store
    {
        $store = Store::factory()->create(['team_id' => Team::factory()->create()->id]);
        $this->category($store, 'TheirCategory');

        return $store;
    }

    public function test_a_storeless_team_is_not_offered_another_merchants_categories(): void
    {
        $this->otherMerchant();

        $this->loadCategoryOptionsAs(Team::factory()->create())->assertReturned([]);
    }

    public function test_a_merchant_is_offered_only_their_own_categories(): void
    {
        $this->otherMerchant();
        $team = Team::factory()->create();
        $this->category(Store::factory()->create(['team_id' => $team->id]), 'OurCategory');

        $this->loadCategoryOptionsAs($team)
            ->assertReturned(fn (array $options): bool => array_column($options, 'label') === ['OurCategory']);
    }
}
