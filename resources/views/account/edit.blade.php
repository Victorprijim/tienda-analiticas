@extends('layouts.app')
@section('title', 'Mi cuenta')
@section('content')
<div class="max-w-xl mx-auto space-y-8">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
        <h1 class="text-2xl font-bold mb-6">Mis datos</h1>
        @include('partials.errors')
        <form method="POST" action="{{ route('cuenta.update') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium mb-1" for="name">Nombre</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" for="phone">Teléfono</label>
                <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" for="address">Dirección de envío</label>
                <input id="address" name="address" value="{{ old('address', $user->address) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1" for="password">Nueva contraseña</label>
                    <input id="password" type="password" name="password" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1" for="password_confirmation">Repetir contraseña</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                </div>
            </div>
            <button class="bg-indigo-600 text-white rounded-lg px-5 py-2 hover:bg-indigo-700">Guardar cambios</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-red-200 p-8">
        <h2 class="text-lg font-bold text-red-700 mb-2">Eliminar cuenta</h2>
        <p class="text-sm text-slate-600 mb-4">Esta acción es permanente. Confirma tu contraseña para continuar.</p>
        @if ($errors->delete->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">{{ $errors->delete->first() }}</div>
        @endif
        <form method="POST" action="{{ route('cuenta.destroy') }}" class="flex gap-3" onsubmit="return confirm('¿Seguro que quieres eliminar tu cuenta?')">
            @csrf
            @method('DELETE')
            <input type="password" name="password" placeholder="Contraseña" required class="flex-1 rounded-lg border border-slate-300 px-3 py-2">
            <button class="bg-red-600 text-white rounded-lg px-5 py-2 hover:bg-red-700">Eliminar</button>
        </form>
    </div>
</div>
@endsection
