
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONEJETE SOCKS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans text-gray-800">

    <!-- Barra de navegación / Encabezado -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-indigo-600">CONEJETE SOCKS</h1>

            <!-- Botones de Inicio de Sesión / Registro -->
            <nav class="flex space-x-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md font-medium hover:bg-indigo-700 transition">
                            Mi Cuenta
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 border border-indigo-600 text-indigo-600 rounded-md font-medium hover:bg-indigo-50 transition">
                            Iniciar Sesión
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md font-medium hover:bg-indigo-700 transition">
                                Registrarse
                            </a>
                        @endif
                    @endauth
                @endif
            </nav>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h2 class="text-xl font-semibold mb-6">Catálogo de Productos</h2>

        @if(!empty($products))
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="bg-white rounded-lg shadow p-4">
                        <h3 class="font-bold text-lg">{{ $product->name ?? 'Calcetines' }}</h3>
                        <p class="text-gray-600">${{ $product->price ?? '0.00' }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white p-6 rounded-lg shadow text-center text-gray-500">
                No hay productos disponibles por el momento.
            </div>
        @endif
    </main>

</body>
</html>
