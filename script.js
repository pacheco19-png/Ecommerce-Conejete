// Función para cambiar de vista de forma dinámica
function cambiarVista(targetId) {
    const sections = document.querySelectorAll('.view-section');
    sections.forEach(section => {
        section.classList.remove('active-view');
    });

    const targetSection = document.getElementById(targetId);
    if (targetSection) {
        targetSection.classList.add('active-view');
    }

    const navLinks = document.querySelectorAll('.main-nav .nav-link');
    navLinks.forEach(link => {
        if (link.getAttribute('data-target') === targetId) {
            link.classList.add('active-tab');
        } else {
            link.classList.remove('active-tab');
        }
    });

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

document.addEventListener('DOMContentLoaded', () => {
    // Control de pestañas del menú superior
    const navLinks = document.querySelectorAll('.main-nav .nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const target = link.getAttribute('data-target');
            cambiarVista(target);
        });
    });

    // Lógica de Movimiento del Carrusel de Colecciones (con las flechas)
    const track = document.getElementById('carouselTrack');
    const nextBtn = document.getElementById('nextSlide');
    const prevBtn = document.getElementById('prevSlide');

    if (track && nextBtn && prevBtn) {
        const itemWidth = 220; // Ancho del elemento + separación

        nextBtn.addEventListener('click', () => {
            track.scrollBy({ left: itemWidth, behavior: 'smooth' });
        });

        prevBtn.addEventListener('click', () => {
            track.scrollBy({ left: -itemWidth, behavior: 'smooth' });
        });
    }
});