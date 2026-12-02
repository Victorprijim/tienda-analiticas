@extends('layouts.app')
@section('title', 'Productos')
@section('content')
<div class="grid md:grid-cols-4 gap-8">
    <aside class="md:col-span-1">
        <form method="GET" action="{{ route('productos.index') }}" class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1" for="q">Buscar</label>
                <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nombre o descripción" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" for="categoria">Categoría</label>
                <select id="categoria" name="categoria" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Todas</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(($filters['categoria'] ?? '') === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium mb-1" for="min">Precio mín.</label>
                    <input id="min" type="number" step="0.01" min="0" name="min" value="{{ $filters['min'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" for="max">Precio máx.</label>
                    <input id="max" type="number" step="0.01" min="0" name="max" value="{{ $filters['max'] ?? '' }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" for="orden">Ordenar por</label>
                <select id="orden" name="orden" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach (['novedades' => 'Novedades', 'precio_asc' => 'Precio: menor a mayor', 'precio_desc' => 'Precio: mayor a menor', 'nombre' => 'Nombre'] as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['orden'] ?? 'novedades') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button class="flex-1 bg-indigo-600 text-white rounded-lg py-2 text-sm hover:bg-indigo-700">Filtrar</button>
                <a href="{{ route('productos.index') }}" class="px-3 py-2 text-sm rounded-lg border border-slate-300 hover:bg-slate-50">Limpiar</a>
            </div>
        </form>
    </aside>

    <section class="md:col-span-3">
        @include('partials.errors')
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-bold">Productos</h1>
            <span class="text-sm text-slate-500">{{ $products->total() }} resultados</span>
        </div>
        @if ($products->isEmpty())
            <div class="bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-500">No se han encontrado productos.</div>
        @else
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
            <div class="mt-8">{{ $products->links() }}</div>
        @endif
    </section>
</div>
@endsection
