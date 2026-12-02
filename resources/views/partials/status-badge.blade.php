@php
    $styles = [
        'pendiente' => 'bg-amber-100 text-amber-800',
        'enviado' => 'bg-blue-100 text-blue-800',
        'entregado' => 'bg-green-100 text-green-800',
        'cancelado' => 'bg-red-100 text-red-800',
    ];
@endphp
<span class="px-2 py-1 rounded-full text-xs font-medium {{ $styles[$order->status] ?? 'bg-slate-100 text-slate-700' }}">{{ $order->status_label }}</span>
