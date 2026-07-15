<?php
/**
 * logout.php — Cierre de sesión
 * Destruye la sesión y redirige al landing page.
 */

require_once __DIR__ . '/includes/auth.php';
cerrarSesion();
