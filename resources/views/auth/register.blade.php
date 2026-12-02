@extends('layouts.app')
@section('title', 'Crear cuenta')
@section('content')
<div class="max-w-md mx-auto bg-white rounded-xl shadow-sm border border-slate-200 p-8">
    <h1 class="text-2xl font-bold mb-6">Crear cuenta</h1>
    @include('partials.errors')
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1" for="name">Nombre</label>
            <input id="name" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" for="password">Contraseña</label>
            <input id="password" type="password" name="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" for="password_confirmation">Repite la contraseña</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <button class="w-full bg-indigo-600 text-white rounded-lg py-2 hover:bg-indigo-700">Crear cuenta</button>
    </form>
    <p class="text-sm text-slate-500 mt-4">¿Ya tienes cuenta? <a class="text-indigo-600 hover:underline" href="{{ route('login') }}">Entra</a></p>
</div>
@endsection
