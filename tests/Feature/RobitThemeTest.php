<?php

namespace Tests\Feature;

use App\Models\Channel;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Product;
use App\Models\Store;
use App\Support\StorefrontTheme;
use App\Support\StorefrontThemes;
use App\View\Storefront\ProductPresenter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RobitThemeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Channel::query()->update(['theme' => 'robit']);
        Store::query()->update(['name' => 'Robit Handloom']);
    }

    public function test_the_theme_can_be_chosen_for_a_channel(): void
    {
        $this->assertArrayHasKey('robit', app(StorefrontThemes::class)->available());
    }

    #[DataProvider('pages')]
    public function test_every_page_has_the_shell_and_no_dead_links(string $route): void
    {
        $html = $this->get(route($route))->assertOk()->getContent();

        $this->assertStringContainsString('href="#main-content"', $html);
        $this->assertStringContainsString('id="site-menu"', $html);
        // The menu button is a link to the footer navigation until JavaScript upgrades it.
        $this->assertMatchesRegularExpression('/<a href="#site-nav"[^>]*data-menu-open/', $html);
        $this->assertStringContainsString('<nav id="site-nav"', $html);

        $this->assertDoesNotMatchRegularExpression('/href="(#|)"/', $html);
        $this->assertDoesNotMatchRegularExpression('/\brobit\.[a-z_]+\.[a-z_]+/', $html, 'A translation key is missing.');
        $this->assertSame(1, preg_match_all('/<h1\b/', $html));
    }

    /** @return array<string, list<string>> */
    public static function pages(): array
    {
        return ['home' => ['home'], 'products' => ['products.index'], 'cart' => ['cart.index'], 'contact' => ['contact']];
    }

    public function test_page_titles_name_the_store_once(): void
    {
        $this->get(route('home'))->assertSee('<title>Home · Robit Handloom</title>', false);
        $this->get(route('products.index'))->assertSee('<title>All products — Robit Handloom</title>', false);
    }

    public function test_navigation_falls_back_to_the_shop_until_the_menu_has_items(): void
    {
        $this->assertStringContainsString('href="'.route('products.index').'"', $this->footerNavigation());

        $this->menu('main', ['Our workshop' => '/our-workshop']);

        $this->assertStringContainsString('Our workshop', $this->footerNavigation());
        $this->assertSame(3, substr_count($this->get(route('home'))->getContent(), '/our-workshop"'));
    }

    public function test_policy_links_come_from_the_footer_menu(): void
    {
        $this->get(route('home'))->assertDontSee('Returns policy');

        $this->menu('footer', ['Returns policy' => '/returns']);

        $this->get(route('home'))->assertSee('Returns policy');
    }

    public function test_the_menu_marks_the_current_page(): void
    {
        $this->get(route('products.index'))->assertSee('aria-current="page"', false);
        $this->get(route('contact'))->assertDontSee('aria-current="page"', false);
    }

    public function test_the_footer_shows_only_contact_details_the_store_has(): void
    {
        Store::query()->update(['email' => null, 'phone' => null, 'social_links' => null]);
        $this->get(route('home'))->assertDontSee('Get in touch');

        Store::query()->update(['email' => 'shop@example.com']);
        $this->get(route('home'))->assertSee('Get in touch')->assertSee('mailto:shop@example.com', false)->assertDontSee('tel:', false);
    }

    public function test_a_card_shows_the_cores_price_and_posts_to_the_cores_cart(): void
    {
        $product = Product::factory()->create(['name' => 'ናሙና ጋቢ', 'price' => 30, 'sale_price' => 24, 'inventory_count' => 5, 'is_featured' => true]);
        $card = app(ProductPresenter::class)->card($product);

        $this->get(route('home'))->assertSee('ናሙና ጋቢ')->assertSee($card['price'])->assertSee('action="'.$card['add_url'].'"', false);

        $this->get(route('home'))->assertDontSee('count-badge', false)->assertSee('empty');
        $this->post($card['add_url'], ['quantity' => 2]);
        $this->get(route('home'))->assertSee('count-badge', false)->assertSee('2 items');
    }

    public function test_the_cart_names_each_product_link_once(): void
    {
        $product = Product::factory()->create(['name' => 'Sample gabi', 'inventory_count' => 5]);
        $this->post(route('cart.add', $product), ['quantity' => 1]);

        $html = $this->get(route('cart.index'))->assertSee('Sample gabi')->getContent();

        $this->assertMatchesRegularExpression('/<a [^>]*tabindex="-1" aria-hidden="true"[^>]*>\s*<img/', $html);
    }

    public function test_a_picture_reserves_its_space_and_loads_late_unless_it_is_the_priority(): void
    {
        $late = $this->render('<x-robit.image src="/a.jpg" alt="Loom" width="800" height="600" caption="A loom" />');
        $this->assertStringContainsString('loading="lazy"', $late);
        $this->assertStringContainsString('width="800" height="600"', $late);
        $this->assertStringContainsString('<figcaption', $late);

        $first = $this->render('<x-robit.image src="/a.jpg" alt="Loom" width="800" height="600" priority />');
        $this->assertStringContainsString('fetchpriority="high"', $first);
        $this->assertStringNotContainsString('loading="lazy"', $first);
    }

    public function test_a_film_waits_for_play_and_is_a_still_without_a_source(): void
    {
        $film = $this->render(<<<'BLADE'
            <x-robit.video poster="/p.jpg" alt="Loom" title="Weaving" width="800" height="450" :sources="['/a.mp4' => 'video/mp4']"
                :captions="[['src' => '/en.vtt', 'lang' => 'en', 'label' => 'English']]">What is said.</x-robit.video>
            BLADE);
        $this->assertStringContainsString('preload="none" poster="/p.jpg"', $film);
        $this->assertStringContainsString('<track kind="captions" src="/en.vtt"', $film);
        $this->assertStringContainsString('What is said.', $film);
        $this->assertStringNotContainsString('autoplay', $film);

        $still = $this->render('<x-robit.video poster="/p.jpg" alt="Loom" title="Weaving" width="800" height="450" />');
        $this->assertStringNotContainsString('<video', $still);
        $this->assertStringContainsString('src="/p.jpg" alt="Loom"', $still);
    }

    /** A half-translated language must not be offered as a finished one. */
    public function test_every_language_has_every_key(): void
    {
        $english = array_keys(Arr::dot(require lang_path('en/robit.php')));

        foreach (glob(lang_path('*/robit.php')) as $file) {
            $this->assertSame([], array_diff($english, array_keys(array_filter(Arr::dot(require $file)))), $file);
        }
    }

    /** WCAG 2.2 AA: 4.5:1 for text, 3:1 for control edges and the current-page mark. */
    #[DataProvider('contrastPairs')]
    public function test_colours_meet_contrast(string $foreground, string $background, float $minimum): void
    {
        $ratio = $this->contrast($this->token($foreground), $this->token($background));

        $this->assertGreaterThanOrEqual($minimum, $ratio, sprintf('%s on %s is %.2f:1', $foreground, $background, $ratio));
    }

    /** @return iterable<string, array{string, string, float}> */
    public static function contrastPairs(): iterable
    {
        $text = [
            'cotton' => ['ink', 'muted', 'wood', 'tilet', 'primary-600', 'primary-700', 'success-700'],
            'white' => ['ink', 'muted', 'wood', 'primary-600', 'primary-700'],
            'surface' => ['ink', 'muted', 'wood', 'primary-700'],
            'linen' => ['ink', 'primary-700', 'wood'],
            'primary-50' => ['ink', 'primary-700'],
            'primary-100' => ['primary-700'],
            'primary-600' => ['white'],
            'primary-700' => ['white'],
            'primary-800' => ['white', 'ink-inverse', 'muted-inverse', 'linen'],
            'success-50' => ['success-700'],
            'success-100' => ['success-700'],
        ];

        foreach ($text as $background => $foregrounds) {
            foreach ($foregrounds as $foreground) {
                yield "{$foreground} on {$background}" => [$foreground, $background, 4.5];
            }
        }

        yield 'control edge on white' => ['stroke', 'white', 3.0];
        yield 'control edge on cotton' => ['stroke', 'cotton', 3.0];
    }

    private function render(string $blade): string
    {
        app(StorefrontTheme::class)->apply('robit');

        return Blade::render($blade);
    }

    private function footerNavigation(): string
    {
        preg_match('#<nav id="site-nav".*?</nav>#s', $this->get(route('home'))->getContent(), $match);

        return $match[0] ?? '';
    }

    /** @param  array<string, string>  $links */
    private function menu(string $slug, array $links): void
    {
        $menu = Menu::query()->create(['name' => $slug, 'slug' => $slug]);

        foreach ($links as $name => $url) {
            MenuItem::create(['menu_id' => $menu->id, 'name' => $name, 'type' => 'link', 'url' => $url, 'target' => '_self', 'parameters' => []]);
        }
    }

    private function token(string $name): string
    {
        $css = file_get_contents(base_path('themes/robit/resources/css/app.css'));

        return match (true) {
            $name === 'white' => 'ffffff',
            preg_match("/--color-{$name}: #([0-9a-f]{6});/", $css, $match) === 1 => $match[1],
            default => $this->fail("The theme does not define --color-{$name}."),
        };
    }

    private function contrast(string $a, string $b): float
    {
        $luminance = function (string $hex): float {
            [$r, $g, $b] = array_map(function (string $pair): float {
                $channel = hexdec($pair) / 255;

                return $channel <= 0.04045 ? $channel / 12.92 : (($channel + 0.055) / 1.055) ** 2.4;
            }, str_split($hex, 2));

            return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
        };

        [$light, $dark] = [max($luminance($a), $luminance($b)), min($luminance($a), $luminance($b))];

        return ($light + 0.05) / ($dark + 0.05);
    }
}
