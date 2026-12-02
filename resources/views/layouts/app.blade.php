<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tienda')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center gap-6">
            <a href="{{ route('productos.index') }}" class="text-xl font-bold text-indigo-600">Tienda</a>
            <nav class="flex items-center gap-4 text-sm flex-1">
                <a href="{{ route('productos.index') }}" class="hover:text-indigo-600">Productos</a>
                @auth
                    <a href="{{ route('pedidos.index') }}" class="hover:text-indigo-600">Mis pedidos</a>
                @endauth
            </nav>
            <div class="flex items-center gap-4 text-sm">
                @auth
                    @if (auth()->user()->is_admin)
                        <a href="/admin" class="text-amber-600 hover:underline">Administración</a>
                    @endif
                    <a href="{{ route('carrito.index') }}" class="hover:text-indigo-600">
                        Carrito
                        <span class="ml-1 bg-indigo-600 text-white rounded-full px-2 py-0.5 text-xs">{{ auth()->user()->cartItems()->sum('quantity') }}</span>
                    </a>
                    <a href="{{ route('cuenta.edit') }}" class="hover:text-indigo-600">{{ auth()->user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-slate-500 hover:text-red-600">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-indigo-600">Entrar</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-3 py-1.5 rounded-lg hover:bg-indigo-700">Crear cuenta</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8 w-full flex-1">
        @if (session('ok'))
            <div class="mb-6 rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm">{{ session('ok') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white py-4 text-center text-sm text-slate-500">Tienda online</footer>
</body>
</html>
