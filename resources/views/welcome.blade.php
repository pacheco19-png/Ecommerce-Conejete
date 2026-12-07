<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONEJETE GLOBAL - Tienda de Calcetines</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
        .qty-controls {
            display: flex;
            align-items: center;
            gap: 6px;
            margin: 8px 0;
        }
        .qty-btn {
            background: #e0e0e0;
            border: none;
            width: 26px;
            height: 26px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        .qty-input {
            width: 35px;
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 12px;
            padding: 2px;
        }
        .search-box {
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-radius: 15px;
            font-size: 12px;
            outline: none;
        }
        .auth-btn {
            padding: 6px 14px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        .auth-btn-outline {
            color: #222;
            border: 1px solid #222;
            background: transparent;
        }
        .auth-btn-outline:hover {
            background: #222;
            color: #fff;
        }
        .auth-btn-solid {
             background: #222;
             color: #ffffff !important;
             border: 1px solid #222;
        }
        .auth-btn-solid:hover {
            background: #444;
            border-color: #444;
            color: #ffffff !important;
        }
    </style>
</head>
<body>

    <!-- HEADER / NAVEGACIÓN -->
    <header class="site-header">
        <div class="logo-container" onclick="cambiarVista('inicio')" style="cursor: pointer;">
            <div class="logo-text">
                <strong><img src="{{ asset('IMAGENES/LogoEmpresa.png') }}" alt="Conejete Global" width="175"></strong>
            </div>
        </div>
        <nav class="main-nav">
            <a href="#" class="nav-link active-tab" data-target="inicio">INICIO</a>
            <a href="#" class="nav-link" data-target="tendencia">TENDENCIA</a>
            <a href="#" class="nav-link" data-target="hombres">HOMBRES</a>
            <a href="#" class="nav-link" data-target="mujeres">MUJERES</a>
            <a href="#" class="nav-link" data-target="kids">NIÑOS</a>
            <a href="#" class="nav-link" data-target="descuentos">DESCUENTOS</a>
        </nav>
        <div class="header-icons" style="display: flex; align-items: center; gap: 12px;">
            <input type="text" id="searchInput" class="search-box" placeholder="🔍 Buscar calcetines...">

            <a href="#" onclick="irAlPago()" style="font-size: 16px; cursor: pointer; text-decoration: none;">
                🛒 <span id="cartCount" style="font-size: 12px; font-weight: bold; color: #b57c3d;"></span>
            </a>

            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="auth-btn auth-btn-outline">Mi Cuenta</a>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="auth-btn auth-btn-solid" style="cursor: pointer;">Salir</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="auth-btn auth-btn-outline">Iniciar sesión</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="auth-btn auth-btn-solid">Registrarse</a>
                    @endif
                @endauth
            @endif
        </div>
    </header>

    <!-- VISTA: INICIO -->
    <section id="inicio" class="view-section active-view">
        <div class="hero-banner">
            <div class="hero-badges"><span>🧦</span><span>🧦</span></div>
            <h1>CALCETINES PARA CADA ESTILO</h1>
            <p>Encuentra tu par favorito</p>
            <button class="btn-primary" onclick="cambiarVista('hombres')">VER COLECCIÓN</button>
        </div>

        <div class="brands-section">
            <div class="brand-card"><img src="{{ asset('IMAGENES/ADIDAS.PNG') }}" width="200" alt=""><span>Adidas</span></div>
            <div class="brand-card"><img src="{{ asset('IMAGENES/ALO.PNG') }}" width="180" alt=""><span>Alo</span></div>
            <div class="brand-card"><img src="{{ asset('IMAGENES/NIKE.PNG') }}" width="180" alt=""><span>Nike</span></div>
        </div>

        <div class="info-section" style="text-align: center; max-width: 600px; margin: 40px auto;">
            <h2 style="font-size: 16px; margin-bottom: 12px;">SUAVIDAD, CALIDAD Y COMODIDAD EN CADA PASO.</h2>
            <p style="font-size: 12px; color: #666; line-height: 1.5;">Elaboradas con materiales seleccionados como algodón suave y fibras resistentes para brindarte un ajuste cómodo, excelente resistencia y una sensación agradable durante todo el día.</p>
        </div>

        <div class="carousel-container-wrapper" style="text-align: center; margin: 40px 0;">
            <h2 style="font-size: 15px; margin-bottom: 25px;">EXPLORA NUESTRAS COLECCIONES</h2>
            <div class="carousel-container" style="display: flex; justify-content: center; gap: 20px; overflow-x: auto; padding: 10px;">
                <div class="carousel-item"><span><img src="{{ asset('IMAGENES/C2.PNG') }}" width="160" alt=""></span></div>
                <div class="carousel-item"><span><img src="{{ asset('IMAGENES/67.PNG') }}" width="160" alt=""></span></div>
                <div class="carousel-item"><span><img src="{{ asset('IMAGENES/Calcetas de pollo.PNG') }}" width="160" alt=""></span></div>
                <div class="carousel-item"><span><img src="{{ asset('IMAGENES/Calcetasnegrocaballero.PNG') }}" width="160" alt=""></span></div>
                <div class="carousel-item"><span><img src="{{ asset('IMAGENES/CAL4.PNG') }}" width="160" alt=""></span></div>
            </div>
        </div>
    </section>

    <!-- VISTA: TENDENCIA -->
    <section id="tendencia" class="view-section">
        <div class="section-card-container">
            <h2 class="section-title-large">TENDENCIA: LO MÁS BUSCADO</h2>
            <div class="products-grid">
                @foreach($products->filter(fn($p) => str_contains(strtoupper($p->apartado), 'TENDENCI')) as $product)
                    @php
                        $img = 'esnupi.PNG';
                        $nombreMayus = strtoupper($product->nombre);
                        if(str_contains($nombreMayus, 'COCARDO')) $img = 'COCARDO.PNG';
                        elseif(str_contains($nombreMayus, 'SAHUR')) $img = 'monito.PNG';
                        elseif(str_contains($nombreMayus, 'DISEÑO')) $img = '67.PNG';
                    @endphp
                    <div class="product-card">
                        <div class="product-img placeholder-card" style="display:flex; justify-content:center; align-items:center; height: 260px;">
                            <img src="{{ asset('IMAGENES/' . $img) }}" width="180" alt="" style="max-height: 220px; object-fit: contain;">
                            <span class="badge-trending">TRENDING</span>
                        </div>
                        <h4>{{ $product->nombre }}</h4>
                        <div class="qty-controls">
                            <button type="button" class="qty-btn" onclick="cambiarCantidad(this, -1)">-</button>
                            <input type="text" class="qty-input" value="1" readonly>
                            <button type="button" class="qty-btn" onclick="cambiarCantidad(this, 1)">+</button>
                        </div>
                        <div class="product-footer">
                            <span class="price">MXN ${{ number_format($product->precio, 2) }}</span>
                            <button type="button" class="btn-add" onclick="agregarAlCarrito('{{ $product->nombre }}', {{ $product->precio }}, 'IMAGENES/{{ $img }}', this)">Agregar</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- VISTA: HOMBRES -->
    <section id="hombres" class="view-section">
        <div class="section-card-container">
            <h2 class="section-title-large">HOMBRES</h2>
            <div class="products-grid">
                @foreach($products->filter(fn($p) => str_contains(strtoupper($p->apartado), 'HOMBRE')) as $product)
                    @php
                        $img = 'ADIDAS.PNG';
                        $nombreMayus = strtoupper($product->nombre);
                        if(str_contains($nombreMayus, 'RAYAS')) $img = 'CAL4.PNG';
                        elseif(str_contains($nombreMayus, 'GRIS')) $img = 'CAL5.PNG';
                        elseif(str_contains($nombreMayus, 'AZUL')) $img = 'azules.PNG';
                    @endphp
                    <div class="product-card">
                        <div class="product-img placeholder-card" style="display:flex; justify-content:center; align-items:center; height: 260px;">
                            <img src="{{ asset('IMAGENES/' . $img) }}" width="180" alt="" style="max-height: 220px; object-fit: contain;">
                        </div>
                        <h4>{{ $product->nombre }}</h4>
                        <div class="qty-controls">
                            <button type="button" class="qty-btn" onclick="cambiarCantidad(this, -1)">-</button>
                            <input type="text" class="qty-input" value="1" readonly>
                            <button type="button" class="qty-btn" onclick="cambiarCantidad(this, 1)">+</button>
                        </div>
                        <div class="product-footer">
                            <span class="price">MXN ${{ number_format($product->precio, 2) }}</span>
                            <button type="button" class="btn-add" onclick="agregarAlCarrito('{{ $product->nombre }}', {{ $product->precio }}, 'IMAGENES/{{ $img }}', this)">Agregar</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- VISTA: MUJERES -->
    <section id="mujeres" class="view-section">
        <div class="section-card-container">
            <h2 class="section-title-large">MUJERES</h2>
            <div class="products-grid">
                @foreach($products->filter(fn($p) => str_contains(strtoupper($p->apartado), 'MUJER')) as $product)
                    @php
                        $img = 'ROSA.PNG';
                        $nombreMayus = strtoupper($product->nombre);
                        if(str_contains($nombreMayus, 'LILA')) $img = 'LILA.jpg';
                        elseif(str_contains($nombreMayus, 'RAYAS')) $img = 'rayas.PNG';
                        elseif(str_contains($nombreMayus, 'BLANCO')) $img = 'BLANCOS.PNG';
                    @endphp
                    <div class="product-card">
                        <div class="product-img placeholder-card" style="display:flex; justify-content:center; align-items:center; height: 260px;">
                            <img src="{{ asset('IMAGENES/' . $img) }}" width="180" alt="" style="max-height: 220px; object-fit: contain;">
                        </div>
                        <h4>{{ $product->nombre }}</h4>
                        <div class="qty-controls">
                            <button type="button" class="qty-btn" onclick="cambiarCantidad(this, -1)">-</button>
                            <input type="text" class="qty-input" value="1" readonly>
                            <button type="button" class="qty-btn" onclick="cambiarCantidad(this, 1)">+</button>
                        </div>
                        <div class="product-footer">
                            <span class="price">MXN ${{ number_format($product->precio, 2) }}</span>
                            <button type="button" class="btn-add" onclick="agregarAlCarrito('{{ $product->nombre }}', {{ $product->precio }}, 'IMAGENES/{{ $img }}', this)">Agregar</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- VISTA: KIDS -->
    <section id="kids" class="view-section">
        <div class="section-card-container">
            <h2 class="section-title-large">NIÑOS</h2>
            <div class="products-grid">
                @foreach($products->filter(fn($p) => str_contains(strtoupper($p->apartado), 'KID')) as $product)
                    @php
                        $img = 'DINO.PNG';
                        $nombreMayus = strtoupper($product->nombre);
                        if(str_contains($nombreMayus, 'ESTRELLA')) $img = 'ESTRELLAS.PNG';
                        elseif(str_contains($nombreMayus, 'ANIMAL')) $img = 'Animalitos.PNG';
                        elseif(str_contains($nombreMayus, 'ARCOÍRIS') || str_contains($nombreMayus, 'ARCOIRIS')) $img = 'Arcoiris.PNG';
                    @endphp
                    <div class="product-card">
                        <div class="product-img placeholder-card" style="display:flex; justify-content:center; align-items:center; height: 260px;">
                            <img src="{{ asset('IMAGENES/' . $img) }}" width="180" alt="" style="max-height: 220px; object-fit: contain;">
                        </div>
                        <h4>{{ $product->nombre }}</h4>
                        <div class="qty-controls">
                            <button type="button" class="qty-btn" onclick="cambiarCantidad(this, -1)">-</button>
                            <input type="text" class="qty-input" value="1" readonly>
                            <button type="button" class="qty-btn" onclick="cambiarCantidad(this, 1)">+</button>
                        </div>
                        <div class="product-footer">
                            <span class="price">MXN ${{ number_format($product->precio, 2) }}</span>
                            <button type="button" class="btn-add" onclick="agregarAlCarrito('{{ $product->nombre }}', {{ $product->precio }}, 'IMAGENES/{{ $img }}', this)">Agregar</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- VISTA: DESCUENTOS -->
    <section id="descuentos" class="view-section">
        <div class="section-card-container">
            <h2 class="section-title-large">DESCUENTOS</h2>
            <div class="products-grid">
                @foreach($products->filter(fn($p) => str_contains(strtoupper($p->apartado), 'DESCUENTO')) as $product)
                    @php
                        $img = 'rancho.PNG';
                        $nombreMayus = strtoupper($product->nombre);
                        if(str_contains($nombreMayus, 'URBANO')) $img = 'CALCETINES_URBANOS.PNG';
                        elseif(str_contains($nombreMayus, 'POLLO') || str_contains($nombreMayus, 'PATAS')) $img = 'PATITAS.PNG';
                        elseif(str_contains($nombreMayus, 'PINPON')) $img = 'PINPON.PNG';
                    @endphp
                    <div class="product-card">
                        <div class="product-img placeholder-card" style="display:flex; justify-content:center; align-items:center; height: 260px;">
                            <img src="{{ asset('IMAGENES/' . $img) }}" width="180" alt="" style="max-height: 220px; object-fit: contain;">
                        </div>
                        <h4>{{ $product->nombre }}</h4>
                        <div class="qty-controls">
                            <button type="button" class="qty-btn" onclick="cambiarCantidad(this, -1)">-</button>
                            <input type="text" class="qty-input" value="1" readonly>
                            <button type="button" class="qty-btn" onclick="cambiarCantidad(this, 1)">+</button>
                        </div>
                        <div class="product-footer">
                            <span class="price">MXN ${{ number_format($product->precio, 2) }}</span>
                            <button type="button" class="btn-add" onclick="agregarAlCarrito('{{ $product->nombre }}', {{ $product->precio }}, 'IMAGENES/{{ $img }}', this)">Agregar</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- VISTA: PAGO (CHECKOUT SIN PAYPAL) -->
    <section id="pago" class="view-section">
        <div class="checkout-container">
            <div class="checkout-header-top">
                <small>FINALIZA TU COMPRA</small>
                <h2>Método de pago</h2>
                <p>Selecciona cómo quieres realizar tu pago de forma segura.</p>
            </div>

            <!-- Pasos -->
            <div class="checkout-steps">
                <div class="step completed"><span class="step-circle">1</span> Entrega</div>
                <div class="step-line"></div>
                <div class="step active"><span class="step-circle">2</span> Pago</div>
                <div class="step-line"></div>
                <div class="step"><span class="step-circle">3</span> Confirmación</div>
            </div>

            <div class="checkout-grid">
                <!-- Métodos de pago (Sin PayPal) -->
                <div class="payment-methods-column">
                    <div class="payment-section-title">Elige tu forma de pago</div>
                    <p class="payment-subtitle">Todos los pagos se procesan mediante plataformas seguras.</p>

                    <label class="payment-option selected">
                        <input type="radio" name="payment" checked>
                        <div class="payment-info">
                            <strong>Tarjeta de crédito o débito</strong>
                            <span>Visa · Mastercard · otras tarjetas participantes</span>
                        </div>
                        <div class="payment-icon-placeholder">💳</div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="payment">
                        <div class="payment-info">
                            <strong>Transferencia bancaria</strong>
                            <span>Recibe los datos para realizar tu transferencia</span>
                        </div>
                        <div class="payment-icon-placeholder">🏛️</div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="payment">
                        <div class="payment-info">
                            <strong>Pago en efectivo</strong>
                            <span>Consulta las opciones disponibles al finalizar tu pedido</span>
                        </div>
                        <div class="payment-icon-placeholder">💵</div>
                    </label>

                    <div class="secure-badge-box">
                        ✓ Tu información de pago está protegida y se utiliza de forma segura.
                    </div>
                </div>

                <!-- Resumen del pedido -->
                <div class="order-summary-column">
                    <div class="summary-card">
                        <h3>Resumen del pedido</h3>

                        <div class="summary-product-row">
                            <img id="summaryImg" src="IMAGENES/ROSA.PNG" alt="Producto">
                            <div class="summary-product-details">
                                <h4 id="summaryTitle">Calcetines corazones</h4>
                                <small>Rosa · Talla mediana · 1 par</small>
                                <span class="summary-item-price" id="summaryPriceItem">$89.00</span>
                            </div>
                        </div>

                        <hr class="summary-divider">

                        <div class="summary-line-item">
                            <span>Subtotal</span>
                            <span id="summarySubtotal">$89.00</span>
                        </div>
                        <div class="summary-line-item">
                            <span>Envío</span>
                            <span class="free-shipping">Gratis</span>
                        </div>

                        <hr class="summary-divider">

                        <div class="summary-total-item">
                            <span>Total</span>
                            <span id="summaryTotal">$89.00 MXN</span>
                        </div>

                        <button class="btn-continue-payment" onclick="alert('¡Compra simulada con éxito!')">CONTINUAR CON EL PAGO</button>

                        <p class="terms-text">Al continuar, aceptas nuestros términos y condiciones.</p>

                        <div class="help-section-box">
                            <small>¿Necesitas ayuda?</small>
                            <a href="#">Contacta a nuestro equipo de atención</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer inferior de beneficios -->
            <div class="checkout-footer-benefits">
                <div>Envíos a todo México</div>
                <div>Compra segura</div>
                <div>Múltiples métodos de pago</div>
                <div>Atención personalizada</div>
            </div>
        </div>
    </section>

    <script src="{{ asset('script.js') }}"></script>
</body>
</html>
