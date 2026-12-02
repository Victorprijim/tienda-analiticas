@extends('layouts.app')
@section('title', 'Entrar')
@section('content')
<div class="max-w-md mx-auto bg-white rounded-xl shadow-sm border border-slate-200 p-8">
    <h1 class="text-2xl font-bold mb-6">Iniciar sesión</h1>
    @include('partials.errors')
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" for="password">Contraseña</label>
            <input id="password" type="password" name="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1"> Recordarme</label>
        <button class="w-full bg-indigo-600 text-white rounded-lg py-2 hover:bg-indigo-700">Entrar</button>
    </form>
    <p class="text-sm text-slate-500 mt-4">¿No tienes cuenta? <a class="text-indigo-600 hover:underline" href="{{ route('register') }}">Regístrate</a></p>
</div>
@endsection
