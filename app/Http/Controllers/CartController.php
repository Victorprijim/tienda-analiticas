<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\Analytics;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $items = $request->user()->cartItems()->with('product.category')->get();

        $total = $items->sum(fn (CartItem $item) => $item->product->price * $item->quantity);

        return view('cart.index', compact('items', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::active()->findOrFail($data['product_id']);
        $quantity = (int) ($data['quantity'] ?? 1);

        $item = $request->user()->cartItems()->firstOrNew(['product_id' => $product->id]);
        $newQuantity = min(($item->exists ? $item->quantity : 0) + $quantity, $product->stock);

        if ($newQuantity < 1) {
            return back()->with('error', 'Producto sin stock.');
        }

        $item->quantity = $newQuantity;
        $item->save();

        Analytics::track(Analytics::CART_ADDED, $product->id, ['quantity' => $quantity, 'cart_quantity' => $newQuantity, 'price' => $product->price]);

        return redirect()->route('carrito.index')->with('ok', 'Producto añadido al carrito.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);

        $item = $request->user()->cartItems()->with('product')->findOrFail($id);
        $item->update(['quantity' => min((int) $data['quantity'], max($item->product->stock, 1))]);

        Analytics::track(Analytics::CART_UPDATED, $item->product_id, ['quantity' => $item->quantity]);

        return back()->with('ok', 'Cantidad actualizada.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $item = $request->user()->cartItems()->findOrFail($id);

        Analytics::track(Analytics::CART_REMOVED, $item->product_id, ['quantity' => $item->quantity]);

        $item->delete();

        return back()->with('ok', 'Producto eliminado del carrito.');
    }
}
