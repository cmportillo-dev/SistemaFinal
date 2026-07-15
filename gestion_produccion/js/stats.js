// stats.js — Gráficos con Chart.js + contadores animados

// Espera a que la página se cargue antes de dibujar los gráficos.
document.addEventListener('DOMContentLoaded', () => {

    // 1. GRÁFICO DE BARRAS — PRODUCCIÓN MENSUAL
    const canvasBarras = document.getElementById('chart-produccion'); // Busca el lienzo de dibujo HTML del gráfico.
    if(canvasBarras) {
        const ctxBarras = canvasBarras.getContext('2d');
        // Inicializa un gráfico de barras utilizando la librería Chart.js.
        new Chart(ctxBarras, {
            type: 'bar', // Tipo barra
            data: {
                labels: produccion_mensual.labels, // Los meses (Ene, Feb, Mar, etc.) desde data.js.
                datasets: [{
                    label: 'Órdenes Completadas',
                    data: produccion_mensual.ordenes_completadas, // Las cantidades correspondientes a cada mes.
                    backgroundColor: '#2E75B6', // Color azul para las barras.
                    borderRadius: 6 // Bordes redondeados en las esquinas superiores de las barras.
                }]
            },
            options: {
                responsive: true, // Se adapta automáticamente a pantallas de celulares o computadoras.
                plugins: { legend: { display: false } }, // Oculta la leyenda superior para ahorrar espacio.
                scales: { y: { beginAtZero: true } } // Hace que el eje Y (vertical) empiece obligatoriamente en 0.
            }
        });
    }

    // 2. GRÁFICO DE DONA — DISTRIBUCIÓN DE COSTOS (ABRIL)
    const canvasDona = document.getElementById('chart-costos'); // Busca el lienzo de dibujo de la torta/dona.
    if(canvasDona) {
        const ctxDona = canvasDona.getContext('2d');
        // Toma los valores de costos para el mes de Abril (posición número 3 en el arreglo).
        const abril = {
            materiales: costos_mensuales.materiales[3],
            mano_obra: costos_mensuales.mano_obra[3],
            indirectos: costos_mensuales.indirectos[3]
        };
        // Inicializa el gráfico circular.
        new Chart(ctxDona, {
            type: 'doughnut', // Tipo dona
            data: {
                labels: ['Materiales', 'Mano de Obra', 'Costos Indirectos'], // Tres partes de costo.
                datasets: [{
                    data: [abril.materiales, abril.mano_obra, abril.indirectos], // Los montos del mes de abril.
                    backgroundColor: ['#2E75B6', '#2E7D32', '#E65100'], // Azul para materiales, verde para mano de obra, naranja para indirectos.
                    borderWidth: 0 // Quita los bordes entre porciones para un diseño plano y moderno.
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }, // Muestra los nombres de las categorías abajo.
                    tooltip: {
                        callbacks: {
                            // Formatea los números de costos agregando el signo de guaraníes "Gs." y separador de miles.
                            label: ctx => `Gs. ${ctx.parsed.toLocaleString()}`
                        }
                    }
                }
            }
        });
    }

    // 3. GRÁFICO DE LÍNEAS — EVOLUCIÓN DE COSTOS (TENDENCIAS)
    const canvasLineas = document.getElementById('chart-tendencia'); // Busca el lienzo del gráfico lineal.
    if(canvasLineas) {
        const ctxLineas = canvasLineas.getContext('2d');
        // Inicializa el gráfico de líneas comparativas.
        new Chart(ctxLineas, {
            type: 'line', // Tipo líneas
            data: {
                labels: costos_mensuales.labels, // Los meses del eje X.
                datasets: [
                    {
                        label: 'Materiales',
                        data: costos_mensuales.materiales, // Evolución histórica de costos de materiales.
                        borderColor: '#2E75B6', // Línea azul.
                        tension: 0.4, // Curva ligeramente suavizada (no esquinas puntiagudas).
                        fill: false // No rellena de color debajo de la línea.
                    },
                    {
                        label: 'Mano de Obra',
                        data: costos_mensuales.mano_obra, // Evolución histórica de mano de obra.
                        borderColor: '#2E7D32', // Línea verde.
                        tension: 0.4,
                        fill: false
                    }
                ]
            },
            options: { responsive: true }
        });
    }

    // 4. CONTADORES NUMÉRICOS ANIMADOS (Efecto de incremento)
    // Definimos el ID del elemento HTML, el número final que deseamos alcanzar y el sufijo (+, %, etc.).
    const contadores = [
        { id: 'cnt-ordenes', target: 1248, sufijo: '+' },
        { id: 'cnt-clientes', target: 86, sufijo: '' },
        { id: 'cnt-ahorro', target: 40, sufijo: '%' },
        { id: 'cnt-precision', target: 98, sufijo: '%' }
    ];

    // Crea un observador para iniciar la animación únicamente cuando la sección es visible.
    const observerContador = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            // Si la sección numérica se visualiza en la pantalla:
            if (entry.isIntersecting) {
                const el = entry.target; // El cuadro del número.
                const config = contadores.find(c => c.id === el.id); // Busca la configuración correspondiente.
                if (!config || el.dataset.animado) return; // Evita repetir la animación si ya se ejecutó.
                el.dataset.animado = true; // Marca el elemento como "ya animado".
                
                let count = 0;
                const step = Math.ceil(config.target / 80); // Calcula la velocidad de subida en 80 incrementos.
                
                // Crea un intervalo que se ejecuta cada 20 milisegundos.
                const interval = setInterval(() => {
                    count = Math.min(count + step, config.target); // Incrementa el número sin pasarse del objetivo.
                    el.textContent = count.toLocaleString() + config.sufijo; // Escribe el número en pantalla con su formato.
                    if (count >= config.target) clearInterval(interval); // Cuando llega al final, detiene el temporizador.
                }, 20);
            }
        });
    }, { threshold: 0.5 }); // Debe estar visible al menos un 50% de la sección.

    // Configura cada cuadro numérico en el observador de scroll.
    contadores.forEach(c => {
        const el = document.getElementById(c.id);
        if (el) observerContador.observe(el);
    });
});
