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
});