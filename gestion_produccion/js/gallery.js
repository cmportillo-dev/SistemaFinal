// gallery.js — Renderizado dinámico de tarjetas con filtros interactivos

// Lista de categorías que podemos filtrar en la galería.
const filtros = ['todos', 'ordenes', 'materiales', 'maquinas'];
let filtroActivo = 'todos'; // Por defecto muestra todos los elementos.


// En lugar de renderizar directamente las variables locales 'ordenes', 'materiales' o 'maquinas',
// en un sistema real haríamos una llamada asíncrona (como fetch('/api/materiales')) al servidor.
// El servidor respondería con los datos actualizados de la base de datos y luego
// llamaríamos a esta función para dibujarlos en pantalla.

function renderGaleria(filtro = 'todos') {
    const container = document.querySelector('#galeria-grid'); // Busca el contenedor HTML donde irán las tarjetas.
    if (!container) return;
    
    container.innerHTML = ''; // Limpia el contenedor para que no se dupliquen las tarjetas al filtrar.
    
    let items = []; // Aquí acumularemos las tarjetas que corresponden al filtro seleccionado.

    // 1. CARGAR ÓRDENES DE PRODUCCIÓN
    if (filtro === 'todos' || filtro === 'ordenes') {
        // Mapea la lista 'ordenes' (data.js) para adaptarla al formato visual de la tarjeta.
        items = items.concat(ordenes.map(o => ({
            tipo: 'ordenes',
            titulo: o.producto,
            subtitulo: o.cliente,
            badge: o.estado, // Indica si está: terminado, en proceso o pendiente.
            // Define el color de la insignia según el estado del pedido:
            color: o.estado === 'terminado' ? 'success' // Verde
                 : o.estado === 'en proceso' ? 'warning' // Naranja
                 : 'accent', // Azul
            icono: '🏭',
            detalle: `Fecha: ${o.fecha} | Empleado #${o.id_empleado}`,
            data: o // Guarda los datos crudos para mostrarlos en el JSON del modal.
        })));
    }

    // 2. CARGAR MATERIALES E INVENTARIO
    if (filtro === 'todos' || filtro === 'materiales') {
        // Mapea la lista 'materiales' (data.js) y calcula alertas de stock.
        items = items.concat(materiales.map(m => ({
            tipo: 'materiales',
            titulo: m.nombre,
            subtitulo: `${m.tipo.toUpperCase()} · ${m.unidad}`,
            // REGLA DE ALERTA: Si el stock actual es menor o igual al mínimo, activa "Stock Crítico".
            badge: m.stock_actual <= m.stock_minimo ? 'Stock Crítico' : 'Stock OK',
            color: m.stock_actual <= m.stock_minimo ? 'danger' : 'success', // Rojo si es crítico, verde si está OK.
            icono: '📦',
            detalle: `Stock: ${m.stock_actual} ${m.unidad} | Costo: Gs. ${m.costo_unitario.toLocaleString()}`,
            data: m
        })));
    }

    // 3. CARGAR MAQUINARIAS
    if (filtro === 'todos' || filtro === 'maquinas') {
        // Mapea la lista 'maquinas' (data.js).
        items = items.concat(maquinas.map(mq => ({
            tipo: 'maquinas',
            titulo: mq.nombre,
            subtitulo: mq.tipo.toUpperCase(),
            badge: mq.estado, // Indica si está: activa, mantenimiento o inactiva.
            color: mq.estado === 'activa' ? 'success' 
                 : mq.estado === 'mantenimiento' ? 'warning' : 'danger',
            icono: '⚙️',
            detalle: `Horas de uso: ${mq.uso_horas.toLocaleString()} hs`,
            data: mq
        })));
    }

    // DIBUJAR LAS TARJETAS EN EL HTML
    items.forEach((item, index) => {
        const card = document.createElement('div');
        // Define la estructura CSS y añade un retraso de animación progresivo para que aparezcan una tras otra.
        card.className = `gallery-card card-${item.color} visible`; 
        card.style.animationDelay = `${index * 60}ms`;
        
        // Escribe el contenido HTML de la tarjeta inyectando los datos correspondientes.
        card.innerHTML = `
            <div class="card-icon">${item.icono}</div>
            <span class="card-badge badge-${item.color}">${item.badge.toUpperCase()}</span>
            <h3 class="card-title">${item.titulo}</h3>
            <p class="card-subtitle">${item.subtitulo}</p>
            <p class="card-detail">${item.detalle}</p>
            <!-- Al hacer clic, se llama a abrirModal enviando los datos como texto formateado -->
            <button class="btn-ver-mas" onclick="abrirModal(${JSON.stringify(item).replace(/"/g, '&quot;')})">
                Ver detalle &rarr;
            </button>
        `;
        container.appendChild(card); // Añade la tarjeta al contenedor de la página.
    });
}

// INICIALIZACIÓN DE FILTROS EN LA PÁGINA
document.addEventListener('DOMContentLoaded', () => {
    if(document.querySelector('#galeria-grid')) {
        renderGaleria('todos'); // Muestra todas las tarjetas al cargar por primera vez.

        // Añade un detector de clics a cada botón de filtro (Todos, Órdenes, etc.)
        document.querySelectorAll('.filtro-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Quita la clase 'active' de todos los botones de filtro.
                document.querySelectorAll('.filtro-btn').forEach(b => 
                    b.classList.remove('active'));
                // Le agrega la clase 'active' al botón presionado para pintarlo.
                this.classList.add('active');
                // Llama a renderizar la galería pasando la categoría correspondiente (data-filtro).
                renderGaleria(this.dataset.filtro);
            });
        });
    }
});

// ABRIR VENTANA FLOTANTE (Modal / Lightbox)
window.abrirModal = function(item) {
    const modal = document.querySelector('#modal-overlay'); // Fondo oscuro difuminado.
    const content = document.querySelector('#modal-content'); // Caja del contenido del modal.
    
    if(!modal || !content) return;

    // Rellena el modal con los detalles y escribe el objeto JSON crudo en una etiqueta <pre>
    content.innerHTML = `
        <button id="close-modal">&times;</button>
        <div class="modal-icon">${item.icono}</div>
        <h2>${item.titulo}</h2>
        <span class="card-badge badge-${item.color}" style="position:relative; display:inline-block; top:0; right:0; margin-bottom: 1rem;">${item.badge.toUpperCase()}</span>
        <p>${item.subtitulo}</p>
        <p class="modal-detail">${item.detalle}</p>
        <!-- Muestra el JSON de datos simulando una respuesta cruda de un Backend real -->
        <pre class="modal-json">${JSON.stringify(item.data, null, 2)}</pre>
    `;
    modal.classList.add('active'); // Muestra el modal agregando la clase 'active'.
    document.body.style.overflow = 'hidden'; // Bloquea el scroll de la página de fondo.

    // Configura el botón de cerrar (X).
    document.querySelector('#close-modal').onclick = cerrarModal;
}

// CERRAR VENTANA FLOTANTE
window.cerrarModal = function() {
    const modal = document.querySelector('#modal-overlay');
    if(modal) {
        modal.classList.remove('active'); // Oculta el modal quitando la clase CSS.
        document.body.style.overflow = ''; // Devuelve el scroll normal a la página de fondo.
    }
}

// Cerrar si se hace clic fuera de la caja del modal (en la zona oscura)
document.querySelector('#modal-overlay')?.addEventListener('click', function(e) {
    if (e.target === this) cerrarModal();
});

// Cerrar si se presiona la tecla de Escape (Esc) en el teclado
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') cerrarModal();
});
