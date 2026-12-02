@extends('layouts.app')
@section('title', 'Pedido #'.$order->id)
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Pedido #{{ $order->id }}</h1>
    @include('partials.status-badge', ['order' => $order])
</div>
<div class="grid md:grid-cols-3 gap-8">
    <div class="md:col-span-2 bg-white rounded-xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3">Producto</th>
                    <th class="px-4 py-3">Cantidad</th>
                    <th class="px-4 py-3">Precio</th>
                    <th class="px-4 py-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-3">{{ $item->product_name }}</td>
                        <td class="px-4 py-3">{{ $item->quantity }}</td>
                        <td class="px-4 py-3">{{ number_format($item->price, 2, ',', '.') }} €</td>
                        <td class="px-4 py-3 text-right">{{ number_format($item->price * $item->quantity, 2, ',', '.') }} €</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="px-4 py-3 text-right text-lg font-bold border-t border-slate-100">Total: {{ number_format($order->total, 2, ',', '.') }} €</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-6 text-sm space-y-2">
        <p><span class="text-slate-500">Fecha:</span> {{ $order->created_at->format('d/m/Y H:i') }}</p>
        <p><span class="text-slate-500">Estado de envío:</span> {{ $order->status_label }}</p>
        <p><span class="text-slate-500">Dirección:</span> {{ $order->shipping_address }}</p>
        <a href="{{ route('pedidos.index') }}" class="inline-block text-indigo-600 hover:underline pt-2">Volver a mis pedidos</a>
    </div>
</div>
@endsection
