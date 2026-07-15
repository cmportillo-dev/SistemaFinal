<?php
/**
 * header.php — Cabecera HTML reutilizable para todas las páginas internas
 * 
 * Incluye meta tags, fuentes de Google, CSS base y dashboard.css.
 * Se espera que la variable $titulo esté definida antes de incluir este archivo.
 */

// Variable por defecto para el título de la página
if (!isset($titulo)) {
    $titulo = 'MetalGest';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo); ?> | MetalGest</title>
    <link rel="icon"
        href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><path fill=%22%232E75B6%22 d=%22M95.6,44.2l-9.8-1.5c-0.8-2.9-2.1-5.7-3.8-8.2l5.8-8.1c1-1.4,0.8-3.3-0.5-4.4l-7.4-7.4c-1.1-1.1-2.9-1.4-4.4-0.5l-8.1,5.8c-2.5-1.7-5.3-3-8.2-3.8l-1.5-9.8C57.4,5,56,4,54.4,4h-8.8c-1.6,0-3,1-3.2,2.3L41,16.1c-2.9,0.8-5.7,2.1-8.2,3.8l-8.1-5.8c-1.4-1-3.3-0.8-4.4,0.5l-7.4,7.4c-1.1,1.1-1.4,2.9-0.5,4.4l5.8,8.1c-1.7,2.5-3,5.3-3.8,8.2l-9.8,1.5C3,44.6,2,46,2,47.6v8.8c0,1.6,1,3,2.3,3.2l9.8,1.5c0.8,2.9,2.1,5.7,3.8,8.2l-5.8,8.1c-1,1.4-0.8,3.3,0.5,4.4l7.4,7.4c1.1,1.1,2.9,1.4,4.4,0.5l8.1-5.8c2.5,1.7,5.3,3,8.2,3.8l1.5,9.8C42.6,95,44,96,45.6,96h8.8c1.6,0,3-1,3.2-2.3l1.5-9.8c2.9-0.8,5.7-2.1,8.2-3.8l8.1,5.8c1.4,1,3.3,0.8,4.4-0.5l7.4-7.4c1.1-1.1,1.4-2.9,0.5-4.4l-5.8-8.1c1.7-2.5,3-5.3,3.8-8.2l9.8-1.5c1.4-0.2,2.3-1.6,2.3-3.2v-8.8C98,46,97,44.6,95.6,44.2z M50,71c-11.6,0-21-9.4-21-21s9.4-21,21-21s21,9.4,21,21S61.6,71,50,71z%22/></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/gestion_produccion/css/reset.css">
    <link rel="stylesheet" href="/gestion_produccion/css/variables.css">
    <link rel="stylesheet" href="/gestion_produccion/css/main.css">
    <link rel="stylesheet" href="/gestion_produccion/css/contact.css">
    <link rel="stylesheet" href="/gestion_produccion/css/dashboard.css">
</head>
<body>
    <!-- Botón toggle sidebar en mobile -->
    <button class="sidebar-toggle" onclick="document.querySelector('.sidebar').classList.toggle('open')">☰</button>
    
    <div class="dashboard-layout">
