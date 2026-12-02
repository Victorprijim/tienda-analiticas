@extends('layouts.app')
@section('title', 'Carrito')
@section('content')
<h1 class="text-2xl font-bold mb-6">Tu carrito</h1>
@include('partials.errors')
@if ($items->isEmpty())
    <div class="bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-500">
        Tu carrito está vacío. <a href="{{ route('productos.index') }}" class="text-indigo-600 hover:underline">Ver productos</a>
    </div>
@else
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3">Producto</th>
                    <th class="px-4 py-3">Precio</th>
                    <th class="px-4 py-3">Cantidad</th>
                    <th class="px-4 py-3 text-right">Subtotal</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-3">
                            <a href="{{ route('productos.show', $item->product) }}" class="font-medium hover:text-indigo-600">{{ $item->product->name }}</a>
                            <div class="text-xs text-slate-500">{{ $item->product->category->name }}</div>
                        </td>
                        <td class="px-4 py-3">{{ number_format($item->product->price, 2, ',', '.') }} €</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('carrito.update', $item->id) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ max($item->product->stock, 1) }}" class="w-20 rounded-lg border border-slate-300 px-2 py-1">
                                <button class="text-indigo-600 hover:underline">Actualizar</button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-right font-medium">{{ number_format($item->product->price * $item->quantity, 2, ',', '.') }} €</td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('carrito.destroy', $item->id) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">Quitar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="flex items-center justify-between mt-6">
        <a href="{{ route('productos.index') }}" class="text-indigo-600 hover:underline">Seguir comprando</a>
        <div class="flex items-center gap-6">
            <span class="text-xl font-bold">Total: {{ number_format($total, 2, ',', '.') }} €</span>
            <a href="{{ route('checkout.show') }}" class="bg-indigo-600 text-white rounded-lg px-6 py-2 hover:bg-indigo-700">Finalizar compra</a>
        </div>
    </div>
@endif
@endsection
