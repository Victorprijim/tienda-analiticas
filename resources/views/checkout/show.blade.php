@extends('layouts.app')
@section('title', 'Finalizar compra')
@section('content')
<h1 class="text-2xl font-bold mb-6">Finalizar compra</h1>
@include('partials.errors')
<div class="grid md:grid-cols-2 gap-8">
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h2 class="font-semibold mb-4">Resumen</h2>
        <ul class="divide-y divide-slate-100 text-sm">
            @foreach ($items as $item)
                <li class="py-2 flex justify-between">
                    <span>{{ $item->quantity }} × {{ $item->product->name }}</span>
                    <span>{{ number_format($item->product->price * $item->quantity, 2, ',', '.') }} €</span>
                </li>
            @endforeach
        </ul>
        <p class="mt-4 text-right text-lg font-bold">Total: {{ number_format($total, 2, ',', '.') }} €</p>
    </div>
    <form method="POST" action="{{ route('checkout.store') }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        @csrf
        <h2 class="font-semibold">Datos de envío</h2>
        <div>
            <label class="block text-sm font-medium mb-1" for="shipping_address">Dirección</label>
            <input id="shipping_address" name="shipping_address" value="{{ old('shipping_address', auth()->user()->address) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <button class="w-full bg-indigo-600 text-white rounded-lg py-2 hover:bg-indigo-700">Confirmar pedido</button>
    </form>
</div>
@endsection
