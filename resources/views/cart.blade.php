<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - LANY"S SOCKS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">
    <nav class="bg-indigo-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold tracking-wide">LANY"S SOCKS</h1>
            <a href="/" class="font-medium hover:text-indigo-200">? Volver a la Tienda</a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto py-12 px-6">
        <h2 class="text-3xl font-extrabold text-gray-900 mb-8 border-b pb-4">Tu Carrito de Compras</h2>

        @if(session("success"))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session("success") }}
            </div>
        @endif

        @if(count($cart) > 0)
            <div class="bg-white rounded-xl shadow-md p-6">
                <ul class="divide-y divide-gray-200">
                    @php $total = 0; @endphp
                    @foreach($cart as $id => $details)
                        @php $subtotal = $details["price"] * $details["quantity"]; $total += $subtotal; @endphp
                        <li class="py-4 flex justify-between items-center">
                            <div>
                                <h4 class="text-lg font-bold text-gray-900">{{ $details["name"] }}</h4>
                                <p class="text-gray-500 text-sm">Cantidad: {{ $details["quantity"] }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-lg font-bold text-indigo-600">${{ number_format($subtotal, 2) }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
                
                <div class="mt-6 border-t pt-4 flex justify-between items-center">
                    <span class="text-xl font-bold">Total:</span>
                    <span class="text-2xl font-extrabold text-indigo-600">${{ number_format($total, 2) }}</span>
                </div>

                <div class="mt-8 flex justify-between gap-4">
                    <form action="{{ route("cart.clear") }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2 rounded-lg transition">
                            Vaciar Carrito
                        </button>
                    </form>

                    <form action="{{ route("cart.checkout") }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-lg transition">
                            Finalizar Compra
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="bg-white rounded-xl shadow-md p-8 text-center">
                <p class="text-gray-500 text-lg">El carrito está vacío.</p>
                <a href="/" class="inline-block mt-4 bg-indigo-600 text-white font-semibold px-6 py-2 rounded-lg hover:bg-indigo-700 transition">Ver Productos</a>
            </div>
        @endif
    </main>
</body>
</html>
