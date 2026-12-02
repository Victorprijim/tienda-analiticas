<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Services\Analytics;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $items = $request->user()->cartItems()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('carrito.index')->with('error', 'Tu carrito está vacío.');
        }

        $total = $items->sum(fn (CartItem $item) => $item->product->price * $item->quantity);

        Analytics::track(Analytics::CHECKOUT_STARTED, null, ['items' => $items->count(), 'total' => round($total, 2)]);

        return view('checkout.show', compact('items', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'shipping_address' => ['required', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $items = $user->cartItems()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('carrito.index')->with('error', 'Tu carrito está vacío.');
        }

        foreach ($items as $item) {
            if (! $item->product->active || $item->product->stock < $item->quantity) {
                return redirect()->route('carrito.index')->with('error', "No hay stock suficiente de {$item->product->name}.");
            }
        }

        $order = DB::transaction(function () use ($user, $items, $data) {
            $order = Order::create([
                'user_id' => $user->id,
                'total' => $items->sum(fn (CartItem $item) => $item->product->price * $item->quantity),
                'status' => 'pendiente',
                'shipping_address' => $data['shipping_address'],
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            $user->cartItems()->delete();

            return $order;
        });

        Analytics::track(Analytics::ORDER_PLACED, null, ['order_id' => $order->id, 'total' => $order->total, 'items' => $items->count()]);

        foreach ($items as $item) {
            Analytics::track(Analytics::PRODUCT_PURCHASED, $item->product_id, [
                'order_id' => $order->id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);
        }

        return redirect()->route('pedidos.show', $order)->with('ok', 'Pedido realizado correctamente.');
    }
}
