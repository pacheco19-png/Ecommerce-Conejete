<div class="product-card">
    <div class="placeholder-box product-img">
        <span class="fav-icon">❤️</span>
        🧦
    </div>

    <span style="font-size: 10px; font-weight: bold; color: #888; text-transform: uppercase;">
        {{ $product->apartado }}
    </span>

    <h4 style="text-transform: capitalize;">{{ $product->nombre }}</h4>
    <p class="prod-desc">{{ $product->caracteristicas }}</p>
    <p style="font-size: 10px; color: #999; margin-bottom: 10px;">
        Código: {{ $product->codigo_calceta }} | Stock: {{ $product->existencia }}
    </p>

    <div class="product-footer">
        <span class="price">${{ number_format($product->precio, 2) }}</span>

        <form action="{{ route('cart.add', $product->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn-add">+ Agregar</button>
        </form>
    </div>
</div>
