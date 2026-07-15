<?php
/**
 * auth.php — Funciones de autenticación y control de acceso
 * 
 * Maneja sesiones PHP nativas, login, verificación de roles
 * y protección de rutas según el rol del usuario.
 */

// Iniciar sesión PHP si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Inicia la sesión del usuario guardando sus datos en $_SESSION.
 *
 * @param string   $rol         'admin', 'empleado' o 'cliente'
 * @param int|null $id_usuario  ID de la tabla usuarios (null para admin)
 * @param int|null $id_empleado ID de la tabla empleados (null si no aplica)
 * @param int|null $id_cliente  ID de la tabla clientes (null si no aplica)
 * @param string   $username    Nombre de usuario para mostrar
 */
function iniciarSesion($rol, $id_usuario = null, $id_empleado = null, $id_cliente = null, $username = '') {
    // Regenerar ID de sesión para prevenir fijación de sesión
    session_regenerate_id(true);
    
    $_SESSION['logueado']    = true;
    $_SESSION['rol']         = $rol;
    $_SESSION['id_usuario']  = $id_usuario;
    $_SESSION['id_empleado'] = $id_empleado;
    $_SESSION['id_cliente']  = $id_cliente;
    $_SESSION['username']    = $username;
}

/**
 * Verifica si hay un usuario logueado.
 *
 * @return bool true si hay sesión activa
 */
function estaLogueado() {
    return isset($_SESSION['logueado']) && $_SESSION['logueado'] === true;
}

/**
 * Retorna el rol del usuario actual.
 *
 * @return string|null 'admin', 'empleado', 'cliente' o null si no hay sesión
 */
function rolActual() {
    return $_SESSION['rol'] ?? null;
}

/**
 * Protege una página verificando que el usuario tenga uno de los roles permitidos.
 * Si no cumple, redirige a login.php con un mensaje de error.
 *
 * @param array $rolesPermitidos Lista de roles que pueden acceder (ej: ['admin', 'empleado'])
 */
function requerirRol($rolesPermitidos) {
    if (!estaLogueado()) {
        header('Location: /gestion_produccion/login.php?error=sesion');
        exit;
    }
    
    $rolUsuario = rolActual();
    if (!in_array($rolUsuario, $rolesPermitidos)) {
        header('Location: /gestion_produccion/login.php?error=permisos');
        exit;
    }
}

/**
 * Cierra la sesión del usuario y redirige al inicio.
 */
function cerrarSesion() {
    $_SESSION = [];
    
    // Eliminar la cookie de sesión si existe
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
    header('Location: /gestion_produccion/index.html');
    exit;
}

/**
 * Verifica que el usuario actual sea el dueño del recurso solicitado.
 * El admin siempre tiene acceso. Empleados y clientes solo a sus propios datos.
 *
 * @param string   $tipo 'empleado' o 'cliente'
 * @param int      $id   ID del recurso a verificar
 * @return bool    true si tiene permiso
 */
function esPropietario($tipo, $id) {
    if (rolActual() === 'admin') {
        return true;
    }
    
    if ($tipo === 'empleado' && rolActual() === 'empleado') {
        return (int)$_SESSION['id_empleado'] === (int)$id;
    }
    
    if ($tipo === 'cliente' && rolActual() === 'cliente') {
        return (int)$_SESSION['id_cliente'] === (int)$id;
    }
    
    return false;
}
