<?php

namespace Tests\Feature;

use App\Models\Analytic;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopFlowTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $attributes = []): Product
    {
        $category = Category::firstOrCreate(['name' => 'Hogar']);

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Lámpara de Mesa',
            'price' => 30,
            'stock' => 10,
            'description' => 'Descripción del producto',
        ], $attributes));
    }

    public function test_registration_login_and_logout_are_tracked(): void
    {
        $this->post('/registro', [
            'name' => 'Ana',
            'email' => 'ana@test.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('productos.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('analytics', ['key' => 'register']);

        $this->post('/logout');
        $this->assertGuest();

        $this->post('/login', ['email' => 'ana@test.test', 'password' => 'password123'])->assertRedirect();
        $this->assertDatabaseHas('analytics', ['key' => 'login']);
    }

    public function test_invalid_login_is_rejected(): void
    {
        User::factory()->create(['email' => 'a@test.test']);

        $this->from('/login')->post('/login', ['email' => 'a@test.test', 'password' => 'incorrecta'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
    }

    public function test_profile_update_and_account_deletion(): void
    {
        $user = User::factory()->create(['password' => 'password123']);

        $this->actingAs($user)->put('/cuenta', [
            'name' => 'Nuevo Nombre',
            'email' => $user->email,
            'phone' => '600000000',
            'address' => 'Calle 1',
        ])->assertRedirect(route('cuenta.edit'));

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Nuevo Nombre', 'phone' => '600000000']);

        $this->actingAs($user)->delete('/cuenta', ['password' => 'mala'])->assertSessionHasErrors('password', null, 'delete');
        $this->assertDatabaseHas('users', ['id' => $user->id]);

        $this->actingAs($user)->delete('/cuenta', ['password' => 'password123'])->assertRedirect(route('productos.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_search_filters_and_sorting(): void
    {
        $this->product(['name' => 'Lámpara Barata', 'price' => 10]);
        $this->product(['name' => 'Lámpara Cara', 'price' => 90]);
        $this->product(['name' => 'Sartén', 'price' => 20]);

        $this->get('/?q=Lámpara&min=5&max=50')
            ->assertOk()
            ->assertSee('Lámpara Barata')
            ->assertDontSee('Lámpara Cara')
            ->assertDontSee('Sartén');

        $this->get('/?orden=precio_desc')->assertOk()->assertSeeInOrder(['Lámpara Cara', 'Sartén', 'Lámpara Barata']);
        $this->get('/?categoria=hogar')->assertOk()->assertSee('Sartén');

        $this->assertDatabaseHas('analytics', ['key' => 'product_searched']);
        $this->get('/');
        $this->assertDatabaseHas('analytics', ['key' => 'product_listed']);
    }

    public function test_cart_requires_authentication(): void
    {
        $this->get('/carrito')->assertRedirect('/login');
    }

    public function test_full_purchase_funnel_creates_analytics_and_order(): void
    {
        $user = User::factory()->create();
        $product = $this->product();

        $this->get(route('productos.show', $product))->assertOk()->assertSee('Lámpara de Mesa');

        $this->actingAs($user)->post('/carrito', ['product_id' => $product->id, 'quantity' => 2])->assertRedirect(route('carrito.index'));
        $item = CartItem::first();
        $this->assertSame(2, $item->quantity);

        $this->actingAs($user)->patch("/carrito/{$item->id}", ['quantity' => 3])->assertRedirect();
        $this->assertSame(3, $item->fresh()->quantity);

        $this->actingAs($user)->get('/carrito')->assertOk()->assertSee('Lámpara de Mesa');
        $this->actingAs($user)->get('/checkout')->assertOk();

        $this->actingAs($user)->post('/checkout', ['shipping_address' => 'Calle Falsa 123'])->assertRedirect();

        $order = Order::with('items')->first();
        $this->assertSame('pendiente', $order->status);
        $this->assertEquals(90, $order->total);
        $this->assertSame(3, $order->items->first()->quantity);
        $this->assertSame(0, CartItem::count());
        $this->assertSame(7, $product->fresh()->stock);

        $this->actingAs($user)->get("/pedidos/{$order->id}")->assertOk()->assertSee('Calle Falsa 123');
        $this->actingAs($user)->get('/pedidos')->assertOk();

        foreach (['product_viewed', 'cart_added', 'cart_updated', 'checkout_started', 'order_placed', 'product_purchased'] as $key) {
            $this->assertTrue(Analytic::where('key', $key)->exists(), "Falta la analítica {$key}");
        }
    }

    public function test_cart_remove_is_tracked(): void
    {
        $user = User::factory()->create();
        $product = $this->product();
        $item = CartItem::create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 1]);

        $this->actingAs($user)->delete("/carrito/{$item->id}")->assertRedirect();

        $this->assertSame(0, CartItem::count());
        $this->assertDatabaseHas('analytics', ['key' => 'cart_removed', 'product_id' => $product->id]);
    }

    public function test_user_cannot_see_other_users_orders(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $order = Order::create(['user_id' => $owner->id, 'total' => 10, 'shipping_address' => 'X']);

        $this->actingAs($other)->get("/pedidos/{$order->id}")->assertNotFound();
    }

    public function test_checkout_with_empty_cart_redirects(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/checkout')->assertRedirect(route('carrito.index'));
    }
}
