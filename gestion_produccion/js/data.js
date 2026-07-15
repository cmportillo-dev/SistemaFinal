// data.js — Simulación del Diagrama Entidad-Relación del sistema

// En un sistema web completo, este archivo "data.js" NO existiría.
// En su lugar, estas constantes (productos, materiales, ordenes, maquinas) estarían guardadas
// dentro de tablas en una Base de Datos física (como MySQL, PostgreSQL o SQL Server).
// El Frontend obtendría esta información haciendo una consulta de red (petición GET)
// a un servidor Backend, el cual ejecutaría consultas SQL y devolvería los datos en tiempo real.

// "productos" representa la tabla de productos terminados. 
// Cada producto tiene su costo estándar de fabricación y su precio de venta para calcular la ganancia.
const productos = [
    { id: 1, nombre: "Estructura Metálica Modular", descripcion: "Estructura de acero galvanizado para galpones industriales", unidad: "unidad", costo_estandar: 850000, precio_venta: 1200000, activo: 1 },
    { id: 2, nombre: "Tanque Industrial 5000L", descripcion: "Tanque de acero inoxidable para almacenamiento de líquidos", unidad: "unidad", costo_estandar: 3200000, precio_venta: 4500000, activo: 1 },
    { id: 3, nombre: "Compuerta Deslizante", descripcion: "Compuerta metálica de accionamiento manual", unidad: "unidad", costo_estandar: 420000, precio_venta: 620000, activo: 1 },
    { id: 4, nombre: "Viga Laminada HEA200", descripcion: "Perfil de acero laminado en caliente", unidad: "metro", costo_estandar: 85000, precio_venta: 125000, activo: 1 },
    { id: 5, nombre: "Tolva de Descarga", descripcion: "Tolva cónica de acero para descarga de graneles", unidad: "unidad", costo_estandar: 1800000, precio_venta: 2600000, activo: 1 }
];

// "materiales" representa el stock de materia prima.
// El sistema compara "stock_actual" con "stock_minimo" para alertar si nos estamos quedando sin insumos.
const materiales = [
    { id: 1, nombre: "Chapa de Acero 3mm", tipo: "acero", unidad: "kg", costo_unitario: 8500, stock_actual: 2500, stock_minimo: 500 },
    { id: 2, nombre: "Perfil Cuadrado 40x40", tipo: "acero", unidad: "metro", costo_unitario: 12000, stock_actual: 380, stock_minimo: 100 },
    { id: 3, nombre: "Acero Inoxidable 304", tipo: "acero", unidad: "kg", costo_unitario: 32000, stock_actual: 180, stock_minimo: 200 }, // stock crítico
    { id: 4, nombre: "Electrodo Celulósico 3.25", tipo: "insumo", unidad: "kg", costo_unitario: 28000, stock_actual: 95, stock_minimo: 50 },
    { id: 5, nombre: "Disco de Corte 115mm", tipo: "insumo", unidad: "unidad", costo_unitario: 15000, stock_actual: 240, stock_minimo: 100 },
    { id: 6, nombre: "Aluminio 6061 T6", tipo: "aluminio", unidad: "kg", costo_unitario: 45000, stock_actual: 320, stock_minimo: 80 }
];

// "ordenes" simula la tabla de pedidos de clientes.
// Muestra qué producto se está fabricando, para qué cliente y el estado del trabajo ("pendiente", "en proceso" o "terminado").
const ordenes = [
    { id: 1, id_producto: 1, id_cliente: 3, id_empleado: 2, fecha: "2026-03-15", estado: "terminado", producto: "Estructura Metálica Modular", cliente: "Industrias Guairá S.A." },
    { id: 2, id_producto: 2, id_cliente: 1, id_empleado: 1, fecha: "2026-04-02", estado: "en proceso", producto: "Tanque Industrial 5000L", cliente: "Agropecuaria del Este" },
    { id: 3, id_producto: 3, id_cliente: 2, id_empleado: 3, fecha: "2026-04-10", estado: "pendiente", producto: "Compuerta Deslizante", cliente: "Constructora Itapúa" },
    { id: 4, id_producto: 4, id_cliente: 4, id_empleado: 1, fecha: "2026-04-14", estado: "en proceso", producto: "Viga Laminada HEA200", cliente: "Metalúrgica Ñeembucú" },
    { id: 5, id_producto: 5, id_cliente: 3, id_empleado: 2, fecha: "2026-04-18", estado: "pendiente", producto: "Tolva de Descarga", cliente: "Industrias Guairá S.A." }
];

// "maquinas" representa la maquinaria del taller y sus estados.
// Permite controlar las horas de uso acumuladas y programar mantenimientos preventivos.
const maquinas = [
    { id: 1, nombre: "Torno CNC TK-800", tipo: "torno", estado: "activa", uso_horas: 1240 },
    { id: 2, nombre: "Soldadora MIG Miller 350", tipo: "soldadora", estado: "activa", uso_horas: 980 },
    { id: 3, nombre: "Prensa Hidráulica 200T", tipo: "prensa", estado: "mantenimiento", uso_horas: 2100 },
    { id: 4, nombre: "Cortadora Plasma ESAB", tipo: "corte", estado: "activa", uso_horas: 755 },
    { id: 5, nombre: "Plegadora CNC Durma", tipo: "plegadora", estado: "activa", uso_horas: 1560 },
    { id: 6, nombre: "Fresadora Vertical FV-1", tipo: "fresadora", estado: "inactiva", uso_horas: 3200 }
];

// Datos históricos de costos mensuales (Mano de obra, materiales y costos indirectos de fábrica).
// Se utilizan en stats.js para dibujar los gráficos de tendencias de costos.
const costos_mensuales = {
    labels: ["Ene", "Feb", "Mar", "Abr", "May", "Jun"],
    materiales: [4200000, 3800000, 5100000, 4600000, 5800000, 4900000],
    mano_obra: [2100000, 2100000, 2100000, 2100000, 2100000, 2100000],
    indirectos: [850000, 820000, 910000, 880000, 960000, 900000]
};

// Histórico de órdenes de producción completadas mensualmente.
// Se utiliza en stats.js para dibujar la gráfica de rendimiento de producción.
const produccion_mensual = {
    labels: ["Ene", "Feb", "Mar", "Abr", "May", "Jun"],
    ordenes_completadas: [18, 22, 19, 27, 31, 2]
};
