@extends('layouts.app')
@section('title', 'Mis pedidos')
@section('content')
<h1 class="text-2xl font-bold mb-6">Mis pedidos</h1>
@if ($orders->isEmpty())
    <div class="bg-white rounded-xl border border-slate-200 p-10 text-center text-slate-500">Todavía no has hecho ningún pedido.</div>
@else
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3">Pedido</th>
                    <th class="px-4 py-3">Fecha</th>
                    <th class="px-4 py-3">Artículos</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr class="border-t border-slate-100">
                        <td class="px-4 py-3"><a href="{{ route('pedidos.show', $order) }}" class="text-indigo-600 hover:underline">#{{ $order->id }}</a></td>
                        <td class="px-4 py-3">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">{{ $order->items_count }}</td>
                        <td class="px-4 py-3">@include('partials.status-badge', ['order' => $order])</td>
                        <td class="px-4 py-3 text-right font-medium">{{ number_format($order->total, 2, ',', '.') }} €</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
@endif
@endsection
