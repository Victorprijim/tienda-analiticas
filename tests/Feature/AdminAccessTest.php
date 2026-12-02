<?php

namespace Tests\Feature;

use App\Filament\Widgets\DailyEventsChart;
use App\Filament\Widgets\FunnelChart;
use App\Filament\Widgets\FunnelStats;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Models\Analytic;
use Filament\Auth\Pages\Login;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_panel_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_non_admin_cannot_access_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_access_panel_and_resources(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Escritorio');

        foreach (['analytics', 'exceptions', 'orders', 'products', 'categories', 'users'] as $path) {
            $this->actingAs($admin)->get("/admin/{$path}")->assertOk();
        }
    }

    public function test_funnel_widgets_render_with_data(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        foreach (['product_viewed', 'product_viewed', 'cart_added', 'checkout_started', 'order_placed'] as $key) {
            Analytic::create(['key' => $key]);
        }

        $this->actingAs($admin);

        Livewire::test(FunnelStats::class)->assertSee('Productos vistos')->assertSee('50,0%')->assertSee('Conversión global');
        Livewire::test(FunnelChart::class)->assertSee('Embudo');
        Livewire::test(DailyEventsChart::class)->assertSee('Eventos del embudo');
    }

    public function test_admin_can_change_shipping_status(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $customer = User::factory()->create();
        $order = Order::create(['user_id' => $customer->id, 'total' => 10, 'shipping_address' => 'Calle 1']);

        $this->actingAs($admin);

        Livewire::test(EditOrder::class, ['record' => $order->getRouteKey()])
            ->fillForm(['status' => 'enviado'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('enviado', $order->fresh()->status);
    }

    public function test_admin_can_edit_product_and_pages_render(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create(['name' => 'Hogar']);
        $product = Product::create(['category_id' => $category->id, 'name' => 'Taza', 'price' => 5, 'stock' => 3]);

        $this->actingAs($admin);

        Livewire::test(EditProduct::class, ['record' => $product->getRouteKey()])
            ->fillForm(['price' => 7.5])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals(7.5, $product->fresh()->price);

        $this->get("/admin/products/{$product->getRouteKey()}/edit")->assertOk();
    }

    public function test_admin_can_log_in_through_panel_form_and_client_cannot(): void
    {
        User::factory()->create(['email' => 'admin@tienda.test', 'password' => 'password123', 'is_admin' => true]);
        User::factory()->create(['email' => 'cliente@tienda.test', 'password' => 'password123', 'is_admin' => false]);

        Livewire::test(Login::class)
            ->fillForm(['email' => 'admin@tienda.test', 'password' => 'password123'])
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticated();
        auth()->logout();

        Livewire::test(Login::class)
            ->fillForm(['email' => 'cliente@tienda.test', 'password' => 'password123'])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);
    }
}
