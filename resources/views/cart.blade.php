<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - CONEJETE SOCKS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-50 min-h-screen font-sans text-gray-800">

    <!-- Encabezado -->
    <header class="bg-white shadow-sm border-b border-pink-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-2xl font-black tracking-wider text-pink-600">
                🧦 CONEJETE SOCKS
            </a>
            <a href="{{ url('/') }}" class="text-sm font-bold text-pink-600 hover:text-pink-800">
                ← Seguir Comprando
            </a>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-extrabold text-gray-900 mb-6">🛒 Mi Carrito de Compras</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-xl mb-6 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('cart') && count(session('cart')) > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-6">
                <ul class="divide-y divide-gray-200">
                    @php $total = 0; @endphp
                    @foreach(session('cart') as $id => $details)
                        @php
                            $subtotal = $details['precio'] * $details['quantity'];
                            $total += $subtotal;
                        @endphp
                        <li class="py-4 flex justify-between items-center">
                            <div>
                                <span class="text-xs font-bold uppercase px-2 py-0.5 bg-pink-100 text-pink-700 rounded-full">
                                    {{ $details['apartado'] ?? 'Calcetines' }}
                                </span>
                                <h3 class="text-lg font-bold text-gray-800 capitalize mt-1">{{ $details['nombre'] }}</h3>
                                <p class="text-sm text-gray-500">
                                    Precio unitario: ${{ number_format($details['precio'], 2) }} | Cantidad: {{ $details['quantity'] }}
                                </p>
                            </div>
                            <div class="text-right">
                                <span class="text-lg font-extrabold text-pink-600">${{ number_format($subtotal, 2) }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-6 pt-4 border-t border-gray-100 flex justify-between items-center">
                    <div>
                        <span class="text-gray-500 text-sm">Total a pagar:</span>
                        <p class="text-3xl font-black text-pink-600">${{ number_format($total, 2) }}</p>
                    </div>

                    <div class="flex gap-3">
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-bold py-2.5 px-4 rounded-xl transition">
                                Vaciar Carrito
                            </button>
                        </form>

                        <button onclick="alert('¡Gracias por tu pedido en CONEJETE SOCKS! Proceso de pago en desarrollo.')" class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-bold py-2.5 px-6 rounded-xl shadow transition">
                            Proceder al Pago
                        </button>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-sm border border-pink-100 p-8 text-center text-gray-500">
                <p class="text-lg font-medium">Tu carrito está vacío actualmente.</p>
                <a href="{{ url('/') }}" class="inline-block mt-4 bg-pink-500 hover:bg-pink-600 text-white text-sm font-bold py-2 px-6 rounded-xl transition shadow">
                    Explorar Catálogo
                </a>
            </div>
        @endif
    </main>

</body>
</html>
