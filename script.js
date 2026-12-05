// Función para cambiar de vista de forma dinámica entre las pestañas
function cambiarVista(targetId) {
    // Ocultar todas las pestañas
    const sections = document.querySelectorAll('.view-section');
    sections.forEach(section => {
        section.classList.remove('active-view');
    });

    // Mostrar la vista seleccionada
    const targetSection = document.getElementById(targetId);
    if (targetSection) {
        targetSection.classList.add('active-view');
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

    // Desplazamiento suave hacia arriba al cambiar de pestaña
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Función interactiva para seleccionar un producto y llevar al usuario directo al apartado de pago cargando sus datos
function seleccionarProducto(nombre, precio, imagenUrl) {
    // Actualizar los elementos visuales del resumen de pago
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

    // Cambiar dinámicamente a la vista de pago
    cambiarVista('pago');
}

document.addEventListener('DOMContentLoaded', () => {
    // Escuchar clics en los enlaces de navegación superior
    const navLinks = document.querySelectorAll('.main-nav .nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const target = link.getAttribute('data-target');
            cambiarVista(target);
        });
    });

    // Lógica del carrusel de colecciones con las flechas
    const track = document.getElementById('carouselTrack');
    const nextBtn = document.getElementById('nextSlide');
    const prevBtn = document.getElementById('prevSlide');

    if (track && nextBtn && prevBtn) {
        const itemWidth = 220; // Ancho de desplazamiento por clic

        nextBtn.addEventListener('click', () => {
            track.scrollBy({ left: itemWidth, behavior: 'smooth' });
        });

        prevBtn.addEventListener('click', () => {
            track.scrollBy({ left: -itemWidth, behavior: 'smooth' });
        });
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
});