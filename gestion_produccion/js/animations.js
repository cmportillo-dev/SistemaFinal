// animations.js — Intersection Observer API (Controlador de Animaciones al hacer Scroll)

// Espera a que todo el HTML de la página esté cargado antes de ejecutar el código JS.
document.addEventListener('DOMContentLoaded', () => {
    
    // Busca en la página todos los elementos que tengan las clases de animación (como las tarjetas o secciones).
    const elementos = document.querySelectorAll(
        '.section-animate, .gallery-card, .feature-card, .stat-card, .info-card'
    );

    // Crea un 'Observador' (vigilante de pantalla) que detecta cuándo un elemento aparece en el rango visible.
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            // Si el elemento entra en la zona visible de la pantalla:
            if (entry.isIntersecting) {
                // Le agrega la clase CSS 'visible' (lo que dispara la transición y hace que aparezca).
                entry.target.classList.add('visible');
                // Deja de observar este elemento para que la animación no se repita y solo se ejecute una vez.
                observer.unobserve(entry.target);
            }
        });
    }, {
        // El elemento debe estar visible al menos en un 15% para activarse.
        threshold: 0.15,
        // Pequeño margen inferior para que la animación empiece justo antes de tocar el borde de la pantalla.
        rootMargin: '0px 0px -50px 0px'
    });

    // Le indica al vigilante (observador) que empiece a controlar cada uno de los elementos de la lista.
    elementos.forEach(el => observer.observe(el));
});
