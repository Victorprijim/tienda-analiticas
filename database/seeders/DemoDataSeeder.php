<?php

namespace Database\Seeders;

use App\Models\Analytic;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\Analytics;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2026);

        $customers = collect([
            ['Lucía Fernández', 'lucia@tienda.test', 'Avenida de la Constitución 5, Sevilla'],
            ['Marcos Ortega', 'marcos@tienda.test', 'Calle Gran Vía 44, Madrid'],
            ['Elena Navarro', 'elena@tienda.test', 'Passeig de Gràcia 90, Barcelona'],
            ['Pablo Ruiz', 'pablo@tienda.test', 'Calle Colón 17, Valencia'],
        ])->map(fn (array $c) => User::updateOrCreate(
            ['email' => $c[1]],
            ['name' => $c[0], 'password' => 'password123', 'address' => $c[2]],
        ));

        $customers->push(User::where('email', 'cliente@tienda.test')->first());

        $products = Product::all();
        $statuses = ['pendiente', 'enviado', 'entregado', 'entregado', 'cancelado'];

        for ($i = 0; $i < 160; $i++) {
            $at = Carbon::now()->subDays(mt_rand(0, 13))->subMinutes(mt_rand(0, 1400));
            $session = Str::random(40);
            $user = mt_rand(1, 100) <= 55 ? $customers->random() : null;
            $viewed = $products->random(mt_rand(1, 4));

            $this->event(Analytics::PRODUCT_LISTED, $session, $at, $user, null, ['results' => $products->count(), 'page' => 1]);

            if (mt_rand(1, 100) <= 30) {
                $this->event(Analytics::PRODUCT_SEARCHED, $session, $at->copy()->addSeconds(20), $user, null, ['filters' => ['q' => 'demo'], 'results' => mt_rand(1, 6)]);
            }

            foreach ($viewed as $n => $product) {
                $this->event(Analytics::PRODUCT_VIEWED, $session, $at->copy()->addSeconds(40 + $n * 30), $user, $product->id, ['name' => $product->name]);
            }

            if (! $user || mt_rand(1, 100) > 55) {
                continue;
            }

            $cart = $viewed->take(mt_rand(1, $viewed->count()));

            foreach ($cart as $product) {
                $this->event(Analytics::CART_ADDED, $session, $at->copy()->addMinutes(3), $user, $product->id, ['quantity' => 1, 'price' => $product->price]);
            }

            if (mt_rand(1, 100) <= 15) {
                $removed = $cart->first();
                $this->event(Analytics::CART_REMOVED, $session, $at->copy()->addMinutes(4), $user, $removed->id, ['quantity' => 1]);
            }

            if (mt_rand(1, 100) > 55) {
                continue;
            }

            $this->event(Analytics::CHECKOUT_STARTED, $session, $at->copy()->addMinutes(6), $user, null, ['items' => $cart->count()]);

            if (mt_rand(1, 100) > 60) {
                continue;
            }

            $order = Order::create([
                'user_id' => $user->id,
                'total' => $cart->sum('price'),
                'status' => $statuses[array_rand($statuses)],
                'shipping_address' => $user->address ?: 'Calle Mayor 12, Madrid',
            ]);
            $order->forceFill(['created_at' => $at->copy()->addMinutes(8), 'updated_at' => $at->copy()->addMinutes(8)])->save();

            foreach ($cart as $product) {
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => 1,
                    'price' => $product->price,
                ]);
            }

            $this->event(Analytics::ORDER_PLACED, $session, $at->copy()->addMinutes(8), $user, null, ['order_id' => $order->id, 'total' => $order->total, 'items' => $cart->count()]);

            foreach ($cart as $product) {
                $this->event(Analytics::PRODUCT_PURCHASED, $session, $at->copy()->addMinutes(8), $user, $product->id, ['order_id' => $order->id, 'quantity' => 1, 'price' => $product->price]);
            }
        }

        foreach ($customers->take(4) as $user) {
            Analytic::create([
                'key' => Analytics::REGISTER,
                'user_id' => $user->id,
                'session_id' => Str::random(40),
                'metadata' => ['email' => $user->email],
                'created_at' => Carbon::now()->subDays(14),
                'updated_at' => Carbon::now()->subDays(14),
            ]);
        }
    }

    private function event(string $key, string $session, Carbon $at, ?User $user, ?int $productId, array $metadata): void
    {
        Analytic::create([
            'key' => $key,
            'user_id' => $user?->id,
            'product_id' => $productId,
            'session_id' => $session,
            'metadata' => $metadata,
            'created_at' => $at,
            'updated_at' => $at,
        ]);

        if ($user && mt_rand(1, 100) <= 12 && $key === Analytics::PRODUCT_LISTED) {
            Analytic::create([
                'key' => Analytics::LOGIN,
                'user_id' => $user->id,
                'session_id' => $session,
                'metadata' => ['email' => $user->email],
                'created_at' => $at,
                'updated_at' => $at,
            ]);
        }
    }
}
