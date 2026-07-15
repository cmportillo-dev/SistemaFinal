// navbar.js — Menú interactivo, navegación suave y efectos del encabezado

// Ejecuta el código una vez que el HTML de la página se ha cargado por completo.
document.addEventListener('DOMContentLoaded', () => {
    
    // 1. CONTROL DEL MENÚ MÓVIL (Menú hamburguesa)
    const hamburger = document.querySelector('.hamburger'); // El botón de las tres líneas en móviles.
    const navMenu = document.querySelector('.nav-menu');    // El menú flotante que contiene los enlaces.
    
    if(hamburger) {
        // Escucha cuando el usuario hace clic en el botón del menú.
        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');   // Muestra o esconde el menú agregando/quitando la clase CSS 'active'.
            hamburger.classList.toggle('open');   // Transforma las 3 líneas en una 'X' visual agregando la clase 'open'.
        });
    }

    // 2. DESPLAZAMIENTO SUAVE (Smooth Scroll)
    // Busca todos los enlaces que apunten a secciones de la misma página (los que empiezan con #).
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        // Escucha el clic en cada uno de estos enlaces.
        anchor.addEventListener('click', function(e) {
            e.preventDefault(); // Evita el salto brusco por defecto del navegador.
            const targetId = this.getAttribute('href'); // Obtiene el ID de la sección (ej. '#galeria').
            if(targetId === "#") return;
            
            const target = document.querySelector(targetId); // Busca la sección física en la página.
            if(target) {
                // Desplaza la pantalla suavemente hacia la sección elegida.
                target.scrollIntoView({ behavior: 'smooth' });
                
                // Si el menú móvil estaba abierto, lo cierra automáticamente al hacer clic en un enlace.
                if(navMenu) {
                    navMenu.classList.remove('active');
                }
                if(hamburger) {
                    hamburger.classList.remove('open');
                }
            }
        });
    });

    // 3. DETECTAR SECCIÓN ACTIVA (Resaltar dónde estamos en el menú)
    const sections = document.querySelectorAll('section[id]'); // Todas las secciones de la página.
    const navLinks = document.querySelectorAll('.nav-link');  // Todos los enlaces de navegación del menú.
    
    // Crea un vigilante de pantalla para saber en qué sección está el usuario leyendo actualmente.
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            // Si la sección ocupa al menos el 20% de la pantalla actual:
            if (entry.isIntersecting) {
                // Quita el color azul/activo a todos los enlaces del menú.
                navLinks.forEach(link => link.classList.remove('active'));
                // Busca el enlace específico que corresponde a esta sección y lo pinta de azul.
                const active = document.querySelector(
                    `.nav-link[href="#${entry.target.id}"]`
                );
                if (active) active.classList.add('active');
            }
        });
    }, { threshold: 0.2 }); // Umbral del 20%.
    
    // Le dice al vigilante que vigile cada sección de la página.
    sections.forEach(s => observer.observe(s));

    // 4. CAMBIOS AL HACER SCROLL (Navbar flotante y Botón Volver Arriba)
    const navbar = document.querySelector('#navbar'); // La barra de menú superior.
    const btnTop = document.querySelector('#btn-top'); // El botón redondo flotante con la flecha hacia arriba.
    
    // Escucha cada vez que el usuario hace scroll (baja con el mouse o dedo).
    window.addEventListener('scroll', () => {
        if(navbar) {
            // Si el usuario bajó más de 50 píxeles, agrega la clase 'scrolled' (le da fondo blanco/sombras al navbar).
            // Si vuelve arriba de todo, le quita esa clase para que sea semi-transparente.
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        }
        
        if(btnTop) {
            // Si el usuario bajó más de 300 píxeles, muestra el botón flotante para volver arriba.
            // Si está muy arriba de la página, lo esconde para no molestar visualmente.
            if(window.scrollY > 300) {
                btnTop.classList.add('visible');
            } else {
                btnTop.classList.remove('visible');
            }
        }
    });
});
