@extends('layouts.app')
@section('title', $product->name)
@section('content')
@php
    $colors = ['from-indigo-400 to-indigo-600', 'from-emerald-400 to-emerald-600', 'from-amber-400 to-orange-500', 'from-sky-400 to-blue-600', 'from-rose-400 to-pink-600'];
    $color = $colors[$product->category_id % count($colors)];
@endphp
<nav class="text-sm text-slate-500 mb-4">
    <a href="{{ route('productos.index') }}" class="hover:text-indigo-600">Productos</a> /
    <a href="{{ route('productos.index', ['categoria' => $product->category->slug]) }}" class="hover:text-indigo-600">{{ $product->category->name }}</a>
</nav>
<div class="grid md:grid-cols-2 gap-10">
    <div class="h-80 rounded-xl bg-gradient-to-br {{ $color }} flex items-center justify-center text-white text-8xl font-bold">{{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}</div>
    <div>
        <h1 class="text-3xl font-bold mb-2">{{ $product->name }}</h1>
        <p class="text-3xl font-bold text-indigo-600 mb-4">{{ number_format($product->price, 2, ',', '.') }} €</p>
        <p class="text-slate-600 mb-6">{{ $product->description }}</p>
        <p class="text-sm mb-6">
            @if ($product->stock > 0)
                <span class="text-green-600">{{ $product->stock }} unidades disponibles</span>
            @else
                <span class="text-red-600">Producto agotado</span>
            @endif
        </p>
        @if ($product->stock > 0)
            @auth
                <form method="POST" action="{{ route('carrito.store') }}" class="flex items-center gap-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-20 rounded-lg border border-slate-300 px-3 py-2">
                    <button class="bg-indigo-600 text-white rounded-lg px-6 py-2 hover:bg-indigo-700">Añadir al carrito</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="inline-block bg-indigo-600 text-white rounded-lg px-6 py-2 hover:bg-indigo-700">Entra para comprar</a>
            @endauth
        @endif
    </div>
</div>

@if ($related->isNotEmpty())
    <h2 class="text-xl font-bold mt-14 mb-4">Productos relacionados</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ($related as $item)
            @php($item->setRelation('category', $product->category))
            @include('partials.product-card', ['product' => $item])
        @endforeach
    </div>
@endif
@endsection
