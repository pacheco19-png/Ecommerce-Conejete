let carrito = [];

document.addEventListener('DOMContentLoaded', () => {
    // 1. Buscador en tiempo real
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase().trim();
            const cards = document.querySelectorAll('.product-card');

            cards.forEach(card => {
                const title = card.querySelector('h4')?.innerText.toLowerCase() || '';
                card.style.display = title.includes(query) ? 'block' : 'none';
            });
        });
    }

    // 2. Navegación superior
    const navLinks = document.querySelectorAll('.main-nav .nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const target = link.getAttribute('data-target');
            cambiarVista(target);
        });
    });

    // 3. Opciones de pago
    const paymentOptions = document.querySelectorAll('.payment-option');
    paymentOptions.forEach(option => {
        option.addEventListener('click', () => {
            paymentOptions.forEach(opt => opt.classList.remove('selected'));
            option.classList.add('selected');
            const radio = option.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        });
    });
});

// Cambiar vistas
function cambiarVista(targetId) {
    document.querySelectorAll('.view-section').forEach(sec => sec.classList.remove('active-view'));
    document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active-tab'));

    const targetSection = document.getElementById(targetId);
    if (targetSection) {
        targetSection.classList.add('active-view');
    }

    const targetLink = document.querySelector(`.nav-link[data-target="${targetId}"]`);
    if (targetLink) {
        targetLink.classList.add('active-tab');
    }

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Modificar cantidad en la tarjeta (+ / -)
function cambiarCantidad(btn, delta) {
    const input = btn.parentElement.querySelector('.qty-input');
    let val = parseInt(input.value) || 1;
    val += delta;
    if (val < 1) val = 1;
    input.value = val;
}

// Agregar al carrito
function agregarAlCarrito(nombre, precio, imagen, btnElement) {
    const card = btnElement.closest('.product-card');
    const input = card.querySelector('.qty-input');
    const cantidad = input ? parseInt(input.value) || 1 : 1;

    const itemExistente = carrito.find(p => p.nombre === nombre);
    if (itemExistente) {
        itemExistente.cantidad += cantidad;
    } else {
        carrito.push({ nombre, precio, imagen, cantidad });
    }

    actualizarContadorCarrito();
    alert(`¡Agregado! ${cantidad} par(es) de ${nombre}`);
}

// Actualizar contador del badge 🛒
function actualizarContadorCarrito() {
    const countSpan = document.getElementById('cartCount');
    const totalItems = carrito.reduce((sum, item) => sum + item.cantidad, 0);
    if (countSpan) {
        countSpan.innerText = totalItems > 0 ? `(${totalItems})` : '';
    }
}

// Modificar cantidad desde la pantalla de pago
function modificarCantidadCarrito(index, delta) {
    carrito[index].cantidad += delta;
    if (carrito[index].cantidad <= 0) {
        carrito.splice(index, 1);
    }
    actualizarContadorCarrito();
    renderizarResumenPago();
}

// Eliminar un producto completo del carrito
function eliminarProductoCarrito(index) {
    carrito.splice(index, 1);
    actualizarContadorCarrito();
    renderizarResumenPago();
}

// Renderizar la lista completa de productos en el Checkout
function renderizarResumenPago() {
    const listContainer = document.getElementById('summaryProductsList');
    const subtotalEl = document.getElementById('summarySubtotal');
    const totalEl = document.getElementById('summaryTotal');

    if (!listContainer) return;

    if (carrito.length === 0) {
        listContainer.innerHTML = `
            <div style="text-align: center; color: #888; padding: 20px 0;">
                El carrito está vacío. Agrega calcetines desde la tienda.
            </div>`;
        if (subtotalEl) subtotalEl.innerText = '$0.00';
        if (totalEl) totalEl.innerText = '$0.00 MXN';
        return;
    }

    let html = '';
    let totalAcumulado = 0;

    carrito.forEach((item, index) => {
        const itemTotal = item.precio * item.cantidad;
        totalAcumulado += itemTotal;

        html += `
            <div class="summary-product-row" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px; border-bottom: 1px dashed #eee; padding-bottom: 10px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <img src="/${item.imagen}" alt="${item.nombre}" style="width: 50px; height: 50px; object-fit: contain; border-radius: 6px; background: #f9f9f9;">
                    <div>
                        <h4 style="font-size: 12px; margin: 0; text-transform: uppercase;">${item.nombre}</h4>
                        <small style="color: #777;">$${item.precio.toFixed(2)} c/u</small>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <button onclick="modificarCantidadCarrito(${index}, -1)" style="background: #ddd; border: none; width: 22px; height: 22px; border-radius: 4px; cursor: pointer; font-weight: bold;">-</button>
                    <span style="font-size: 12px; font-weight: bold;">${item.cantidad}</span>
                    <button onclick="modificarCantidadCarrito(${index}, 1)" style="background: #ddd; border: none; width: 22px; height: 22px; border-radius: 4px; cursor: pointer; font-weight: bold;">+</button>
                    <span style="font-size: 12px; font-weight: bold; margin-left: 5px;">$${itemTotal.toFixed(2)}</span>
                    <button onclick="eliminarProductoCarrito(${index})" style="background: transparent; border: none; color: #e60000; cursor: pointer; font-size: 14px; margin-left: 5px;" title="Eliminar">🗑️</button>
                </div>
            </div>
        `;
    });

    listContainer.innerHTML = html;
    if (subtotalEl) subtotalEl.innerText = '$' + totalAcumulado.toFixed(2);
    if (totalEl) totalEl.innerText = '$' + totalAcumulado.toFixed(2) + ' MXN';
}

// Abrir vista de pago
function irAlPago() {
    renderizarResumenPago();
    cambiarVista('pago');
}
function actualizarResumenPago() {
    const lista = document.getElementById('checkoutItemsList');
    const subtotalEl = document.getElementById('summarySubtotal');
    const totalEl = document.getElementById('summaryTotal');
    if (!lista || !subtotalEl || !totalEl) return;

    // Usa la variable global de tu carrito o localStorage
    const carritoActual = typeof cart !== 'undefined'
        ? cart
        : JSON.parse(localStorage.getItem('cart') || '[]');

    if (carritoActual.length === 0) {
        lista.innerHTML = '<p style="color:#777;font-size:0.9rem;margin:12px 0;">Tu carrito está vacío. Agrega calcetines para continuar.</p>';
        subtotalEl.textContent = '$0.00';
        totalEl.textContent = '$0.00 MXN';
        return;
    }

    let total = 0;
    lista.innerHTML = carritoActual.map(item => {
        const cantidad = item.quantity || item.cantidad || 1;
        const precio = parseFloat(item.price || item.precio || 0);
        const subtotalItem = precio * cantidad;
        total += subtotalItem;

        return `
            <div class="summary-product-row" style="margin-bottom: 12px;">
                <img src="${item.image || item.imagen || 'IMAGENES/ROSA.PNG'}" alt="${item.name || item.nombre}">
                <div class="summary-product-details">
                    <h4>${item.name || item.nombre}</h4>
                    <small>Cantidad: ${cantidad}</small>
                    <span class="summary-item-price">$${subtotalItem.toFixed(2)}</span>
                </div>
            </div>
        `;
    }).join('');

    subtotalEl.textContent = `$${total.toFixed(2)}`;
    totalEl.textContent = `$${total.toFixed(2)} MXN`;
}

function finalizarCompra() {
    const carritoActual = typeof cart !== 'undefined'
        ? cart
        : JSON.parse(localStorage.getItem('cart') || '[]');

    if (carritoActual.length === 0) {
        alert('Tu carrito está vacío. Selecciona al menos un calcetín antes de pagar.');
        return;
    }

    alert('¡Compra simulada con éxito!');

    if (typeof cart !== 'undefined') cart.length = 0;
    localStorage.removeItem('cart');
    actualizarResumenPago();
}

document.addEventListener('DOMContentLoaded', actualizarResumenPago);
