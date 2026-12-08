// Estado del carrito de compras
let carrito = [];
let vistaAnteriorAntesDeBusqueda = 'inicio';

// Función para cambiar de vista de forma dinámica entre las pestañas
function cambiarVista(targetId) {
    if (!targetId) return;

    // Si cambia de pestaña manualmente, limpiar filtro de búsqueda si estaba activo
    const searchInput = document.getElementById('searchInput');
    const clearBtn = document.getElementById('clearSearchBtn');
    if (targetId !== 'busqueda-resultados' && searchInput && searchInput.value.trim() !== '') {
        searchInput.value = '';
        if (clearBtn) clearBtn.style.display = 'none';
        restaurarTodasLasCards();
    }

    // Ocultar todas las pestañas
    const sections = document.querySelectorAll('.view-section');
    sections.forEach(section => {
        section.classList.remove('active-view');
        section.style.display = 'none';
    });

    // Mostrar la vista seleccionada
    const targetSection = document.getElementById(targetId);
    if (targetSection) {
        targetSection.classList.add('active-view');
        targetSection.style.display = 'block';
    }

    // Actualizar el estilo activo en el menú principal
    const navLinks = document.querySelectorAll('.main-nav .nav-link');
    navLinks.forEach(link => {
        if (link.getAttribute('data-target') === targetId) {
            link.classList.add('active-tab');
        } else {
            link.classList.remove('active-tab');
        }
    });

    // Si entra a pago, renderizar el carrito actualizado
    if (targetId === 'pago') {
        renderizarCarrito();
    }

    // Desplazamiento suave hacia arriba al cambiar de pestaña
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Función interactiva para seleccionar un producto y llevar al usuario directo al apartado de pago cargando sus datos
function seleccionarProducto(nombre, precio, imagenUrl) {
    agregarAlCarrito(nombre, precio, imagenUrl, 1, false);

    const titleEl = document.getElementById('summaryTitle');
    const priceEl = document.getElementById('summaryPriceItem');
    const subtotalEl = document.getElementById('summarySubtotal');
    const totalEl = document.getElementById('summaryTotal');
    const imgEl = document.getElementById('summaryImg');

    if (titleEl) titleEl.innerText = nombre;
    if (priceEl) priceEl.innerText = `$${precio}.00`;
    if (subtotalEl) subtotalEl.innerText = `$${precio}.00`;
    if (totalEl) totalEl.innerText = `$${precio}.00 MXN`;
    if (imgEl && imagenUrl) imgEl.src = imagenUrl;

    cambiarVista('pago');
}

// Control de botones - y + en cada tarjeta de producto
function cambiarCantidadCard(boton, delta) {
    const row = boton.closest('.qty-selector-row');
    const input = row.querySelector('.qty-input');
    let valorActual = parseInt(input.value, 10) || 1;
    valorActual += delta;
    if (valorActual < 1) valorActual = 1;
    input.value = valorActual;
}

// Botón "Agregar" de cada tarjeta
function agregarDesdeCard(boton) {
    const card = boton.closest('.product-card');
    const nombre = card.querySelector('h4').innerText.trim();
    const precio = parseFloat(card.getAttribute('data-price'));
    const imagenUrl = card.getAttribute('data-img');
    const qtyInput = card.querySelector('.qty-input');
    const cantidad = parseInt(qtyInput.value, 10) || 1;

    agregarAlCarrito(nombre, precio, imagenUrl, cantidad, true);
    qtyInput.value = 1;
}

// Añadir o acumular producto en el carrito
function agregarAlCarrito(nombre, precio, imagenUrl, cantidad, mostrarAviso = true) {
    const existente = carrito.find(item => item.nombre === nombre);
    if (existente) {
        existente.cantidad += cantidad;
    } else {
        carrito.push({
            nombre: nombre,
            precio: precio,
            imagen: imagenUrl,
            cantidad: cantidad
        });
    }

    actualizarBadgeCarrito();
    renderizarCarrito();

    if (mostrarAviso) {
        mostrarToast(`+${cantidad} ${nombre} añadido al carrito`);
    }
}

// Actualizar el número del carrito en la esquina superior derecha
function actualizarBadgeCarrito() {
    const badge = document.getElementById('cartBadge');
    const totalUnidades = carrito.reduce((acc, item) => acc + item.cantidad, 0);
    if (badge) {
        badge.innerText = totalUnidades > 0 ? `(${totalUnidades})` : '';
    }
}

// Renderizar los productos en el Resumen del pedido (Vista Pago)
function renderizarCarrito() {
    const container = document.getElementById('cartItemsContainer');
    const subtotalEl = document.getElementById('summarySubtotal');
    const totalEl = document.getElementById('summaryTotal');

    if (!container) return;

    if (carrito.length === 0) {
        container.innerHTML = `
            <div class="summary-product-row">
                <img id="summaryImg" src="IMAGENES/ROSA.PNG" alt="Producto">
                <div class="summary-product-details">
                    <h4 id="summaryTitle">Calcetines corazones</h4>
                    <small>Rosa · Talla mediana · 1 par</small>
                    <span class="summary-item-price" id="summaryPriceItem">$89.00</span>
                </div>
            </div>
        `;
        if (subtotalEl) subtotalEl.innerText = '$89.00';
        if (totalEl) totalEl.innerText = '$89.00 MXN';
        return;
    }

    let html = '';
    let totalGeneral = 0;

    carrito.forEach((item, index) => {
        const subtotalItem = item.precio * item.cantidad;
        totalGeneral += subtotalItem;

        html += `
            <div class="summary-product-row">
                <img src="${item.imagen}" alt="${item.nombre}">
                <div class="summary-product-details">
                    <h4>${item.nombre}</h4>
                    <small>$${item.precio.toFixed(2)} c/u</small>
                </div>
                <div class="cart-item-controls">
                    <button type="button" class="cart-mini-btn" onclick="modificarCantidadCarrito(${index}, -1)">-</button>
                    <span class="cart-mini-qty">${item.cantidad}</span>
                    <button type="button" class="cart-mini-btn" onclick="modificarCantidadCarrito(${index}, 1)">+</button>
                    <span class="cart-item-subtotal">$${subtotalItem.toFixed(2)}</span>
                    <button type="button" class="cart-delete-btn" onclick="eliminarDelCarrito(${index})" title="Eliminar">🗑️</button>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
    if (subtotalEl) subtotalEl.innerText = `$${totalGeneral.toFixed(2)}`;
    if (totalEl) totalEl.innerText = `$${totalGeneral.toFixed(2)} MXN`;
}

function modificarCantidadCarrito(index, delta) {
    if (!carrito[index]) return;
    carrito[index].cantidad += delta;
    if (carrito[index].cantidad <= 0) {
        carrito.splice(index, 1);
    }
    actualizarBadgeCarrito();
    renderizarCarrito();
}

function eliminarDelCarrito(index) {
    carrito.splice(index, 1);
    actualizarBadgeCarrito();
    renderizarCarrito();
}

function finalizarCompra() {
    alert('¡Compra simulada con éxito!');
    carrito = [];
    actualizarBadgeCarrito();
    renderizarCarrito();
}

// Buscador de calcetines en tiempo real
function filtrarProductos(texto) {
    const query = texto.trim().toLowerCase();
    const clearBtn = document.getElementById('clearSearchBtn');
    if (clearBtn) {
        clearBtn.style.display = query.length > 0 ? 'inline-block' : 'none';
    }

    if (query === '') {
        restaurarTodasLasCards();
        const resultadosSection = document.getElementById('busqueda-resultados');
        if (resultadosSection && resultadosSection.classList.contains('active-view')) {
            cambiarVista(vistaAnteriorAntesDeBusqueda || 'inicio');
        }
        return;
    }

    const activeSection = document.querySelector('.view-section.active-view');
    const activeId = activeSection ? activeSection.id : 'inicio';
    const categoriasConGrid = ['tendencia', 'hombres', 'mujeres', 'kids', 'descuentos'];

    if (categoriasConGrid.includes(activeId)) {
        const cards = activeSection.querySelectorAll('.product-card');
        cards.forEach(card => {
            const nombreData = (card.getAttribute('data-name') || '').toLowerCase();
            const tituloCard = (card.querySelector('h4')?.innerText || '').toLowerCase();
            card.style.display = (nombreData.includes(query) || tituloCard.includes(query)) ? 'flex' : 'none';
        });
    } else {
        if (activeId !== 'busqueda-resultados') {
            vistaAnteriorAntesDeBusqueda = activeId;
        }

        document.querySelectorAll('.view-section').forEach(sec => {
            sec.classList.remove('active-view');
            sec.style.display = 'none';
        });

        const resSection = document.getElementById('busqueda-resultados');
        const resGrid = document.getElementById('searchResultsGrid');
        const noMsg = document.getElementById('noSearchResultsMsg');

        resSection.classList.add('active-view');
        resSection.style.display = 'block';
        resGrid.innerHTML = '';

        const todasLasCards = document.querySelectorAll('#tendencia .product-card, #hombres .product-card, #mujeres .product-card, #kids .product-card, #descuentos .product-card');
        let encontrados = 0;

        todasLasCards.forEach(card => {
            const nombreData = (card.getAttribute('data-name') || '').toLowerCase();
            const tituloCard = (card.querySelector('h4')?.innerText || '').toLowerCase();
            if (nombreData.includes(query) || tituloCard.includes(query)) {
                const clon = card.cloneNode(true);
                clon.style.display = 'flex';
                resGrid.appendChild(clon);
                encontrados++;
            }
        });

        noMsg.style.display = encontrados === 0 ? 'block' : 'none';
    }
}

function restaurarTodasLasCards() {
    document.querySelectorAll('.product-card').forEach(card => {
        card.style.display = 'flex';
    });
}

function limpiarBusqueda() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) searchInput.value = '';
    filtrarProductos('');
}

// Modales de Iniciar Sesión y Registrarse
function abrirModalAuth(tipo) {
    const modal = document.getElementById('authModal');
    const title = document.getElementById('modalAuthTitle');
    const subtitle = document.getElementById('modalAuthSubtitle');
    const nameGroup = document.getElementById('nameFieldGroup');
    const submitBtn = document.getElementById('modalAuthSubmitBtn');

    if (tipo === 'register') {
        title.innerText = 'Registrarse';
        subtitle.innerText = 'Crea tu cuenta en Conejete Global.';
        nameGroup.style.display = 'flex';
        submitBtn.innerText = 'CREAR CUENTA';
    } else {
        title.innerText = 'Iniciar sesión';
        subtitle.innerText = 'Ingresa tus datos para continuar en Conejete Global.';
        nameGroup.style.display = 'none';
        submitBtn.innerText = 'ENTRAR';
    }

    modal.style.display = 'flex';
}

function cerrarModalAuth() {
    document.getElementById('authModal').style.display = 'none';
}

function procesarAuth(event) {
    event.preventDefault();
    const title = document.getElementById('modalAuthTitle').innerText;
    cerrarModalAuth();
    mostrarToast(`${title} completado correctamente`);
    document.getElementById('authForm').reset();
}

// Toast de notificación rápida
function mostrarToast(mensaje) {
    const toast = document.getElementById('toastNotification');
    if (!toast) return;
    toast.innerText = mensaje;
    toast.classList.add('show');
    clearTimeout(toast._timer);
    toast._timer = setTimeout(() => {
        toast.classList.remove('show');
    }, 2200);
}

document.addEventListener('DOMContentLoaded', () => {
    // Asegurar vista inicial visible
    cambiarVista('inicio');

    // Lógica del carrusel de colecciones con las flechas
    const track = document.getElementById('carouselTrack');
    const nextBtn = document.getElementById('nextSlide');
    const prevBtn = document.getElementById('prevSlide');

    if (track && nextBtn && prevBtn) {
        const itemWidth = 220;
        nextBtn.addEventListener('click', () => {
            track.scrollBy({ left: itemWidth, behavior: 'smooth' });
        });
        prevBtn.addEventListener('click', () => {
            track.scrollBy({ left: -itemWidth, behavior: 'smooth' });
        });
    }

    // Evento de búsqueda en tiempo real
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            filtrarProductos(e.target.value);
        });
    }

    const clearSearchBtn = document.getElementById('clearSearchBtn');
    if (clearSearchBtn) {
        clearSearchBtn.addEventListener('click', limpiarBusqueda);
    }

    // Interactividad visual para seleccionar opciones de pago con radio buttons
    const paymentOptions = document.querySelectorAll('.payment-option');
    paymentOptions.forEach(option => {
        option.addEventListener('click', () => {
            paymentOptions.forEach(opt => opt.classList.remove('selected'));
            option.classList.add('selected');
            const radio = option.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        });
    });

    // Cerrar modal al hacer clic fuera de la caja
    const authModal = document.getElementById('authModal');
    if (authModal) {
        authModal.addEventListener('click', (e) => {
            if (e.target === authModal) cerrarModalAuth();
        });
    }
});