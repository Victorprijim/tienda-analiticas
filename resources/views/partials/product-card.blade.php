@php
    $colors = ['from-indigo-400 to-indigo-600', 'from-emerald-400 to-emerald-600', 'from-amber-400 to-orange-500', 'from-sky-400 to-blue-600', 'from-rose-400 to-pink-600'];
    $color = $colors[$product->category_id % count($colors)];
@endphp
<a href="{{ route('productos.show', $product) }}" class="group bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
    <div class="h-40 bg-gradient-to-br {{ $color }} flex items-center justify-center text-white text-5xl font-bold">{{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}</div>
    <div class="p-4 flex-1 flex flex-col">
        <span class="text-xs text-slate-500">{{ $product->category->name }}</span>
        <h3 class="font-semibold group-hover:text-indigo-600">{{ $product->name }}</h3>
        <div class="mt-auto pt-3 flex items-center justify-between">
            <span class="text-lg font-bold">{{ number_format($product->price, 2, ',', '.') }} €</span>
            @if ($product->stock > 0)
                <span class="text-xs text-green-600">En stock</span>
            @else
                <span class="text-xs text-red-600">Agotado</span>
            @endif
        </div>
    </div>
</a>
