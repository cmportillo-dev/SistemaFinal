<?php
/**
 * login.php — Página de inicio de sesión
 * 
 * Flujo:
 * 1. Compara contra credenciales de admin (config/admin.php)
 * 2. Si no es admin, busca en tabla usuarios con password_verify()
 * 3. Redirige al panel correspondiente según el rol
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/admin.php';
require_once __DIR__ . '/includes/auth.php';

// Si ya está logueado, redirigir al panel correspondiente
if (estaLogueado()) {
    $rol = rolActual();
    if ($rol === 'admin')    header('Location: panel_admin.php');
    elseif ($rol === 'empleado') header('Location: panel_empleado.php');
    elseif ($rol === 'cliente')  header('Location: panel_cliente.php');
    exit;
}

$error = '';

// Mensajes de error por parámetro GET (redirecciones desde requerirRol)
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'sesion':
            $error = 'Debés iniciar sesión para acceder a esa página.';
            break;
        case 'permisos':
            $error = 'No tenés permisos para acceder a esa sección.';
            break;
    }
}

// Procesar formulario de login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validación básica
    if (empty($username) || empty($password)) {
        $error = 'Completá ambos campos para continuar.';
    } else {
        // 1. Verificar si es el administrador
        if ($username === ADMIN_USER && $password === ADMIN_PASS) {
            iniciarSesion('admin', null, null, null, ADMIN_USER);
            header('Location: panel_admin.php');
            exit;
        }
        
        // 2. Buscar en la tabla usuarios
        try {
            $db = getDB();
            $stmt = $db->prepare("SELECT id_usuario, username, password_hash, rol, id_empleado, id_cliente, estado 
                                  FROM usuarios WHERE username = :username LIMIT 1");
            $stmt->bindValue(':username', $username, PDO::PARAM_STR);
            $stmt->execute();
            $usuario = $stmt->fetch();
            
            if ($usuario && password_verify($password, $usuario['password_hash'])) {
                // Verificar que la cuenta esté activa
                if ($usuario['estado'] !== 'activo') {
                    $error = 'Tu cuenta está inactiva. Contactá al administrador.';
                } else {
                    // Login exitoso
                    iniciarSesion(
                        $usuario['rol'],
                        $usuario['id_usuario'],
                        $usuario['id_empleado'],
                        $usuario['id_cliente'],
                        $usuario['username']
                    );
                    
                    // Redirigir según rol
                    if ($usuario['rol'] === 'empleado') {
                        header('Location: panel_empleado.php');
                    } else {
                        header('Location: panel_cliente.php');
                    }
                    exit;
                }
            } else {
                $error = 'Usuario o contraseña incorrectos.';
            }
        } catch (PDOException $e) {
            $error = 'Error del sistema. Intentá nuevamente más tarde.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión | MetalGest</title>
    <link rel="icon"
        href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><path fill=%22%232E75B6%22 d=%22M95.6,44.2l-9.8-1.5c-0.8-2.9-2.1-5.7-3.8-8.2l5.8-8.1c1-1.4,0.8-3.3-0.5-4.4l-7.4-7.4c-1.1-1.1-2.9-1.4-4.4-0.5l-8.1,5.8c-2.5-1.7-5.3-3-8.2-3.8l-1.5-9.8C57.4,5,56,4,54.4,4h-8.8c-1.6,0-3,1-3.2,2.3L41,16.1c-2.9,0.8-5.7,2.1-8.2,3.8l-8.1-5.8c-1.4-1-3.3-0.8-4.4,0.5l-7.4,7.4c-1.1,1.1-1.4,2.9-0.5,4.4l5.8,8.1c-1.7,2.5-3,5.3-3.8,8.2l-9.8,1.5C3,44.6,2,46,2,47.6v8.8c0,1.6,1,3,2.3,3.2l9.8,1.5c0.8,2.9,2.1,5.7,3.8,8.2l-5.8,8.1c-1,1.4-0.8,3.3,0.5,4.4l7.4,7.4c1.1,1.1,2.9,1.4,4.4,0.5l8.1-5.8c2.5,1.7,5.3,3,8.2,3.8l1.5,9.8C42.6,95,44,96,45.6,96h8.8c1.6,0,3-1,3.2-2.3l1.5-9.8c2.9-0.8,5.7-2.1,8.2-3.8l8.1,5.8c1.4,1,3.3,0.8,4.4-0.5l7.4-7.4c1.1-1.1,1.4-2.9,0.5-4.4l-5.8-8.1c1.7-2.5,3-5.3,3.8-8.2l9.8-1.5c1.4-0.2,2.3-1.6,2.3-3.2v-8.8C98,46,97,44.6,95.6,44.2z M50,71c-11.6,0-21-9.4-21-21s9.4-21,21-21s21,9.4,21,21S61.6,71,50,71z%22/></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/reset.css">
    <link rel="stylesheet" href="css/variables.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/contact.css">
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
    <div class="auth-page">
        <div class="auth-card">
            <!-- Logo y marca -->
            <div class="auth-brand">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">
                    <path d="M95.6,44.2l-9.8-1.5c-0.8-2.9-2.1-5.7-3.8-8.2l5.8-8.1c1-1.4,0.8-3.3-0.5-4.4l-7.4-7.4c-1.1-1.1-2.9-1.4-4.4-0.5l-8.1,5.8c-2.5-1.7-5.3-3-8.2-3.8l-1.5-9.8C57.4,5,56,4,54.4,4h-8.8c-1.6,0-3,1-3.2,2.3L41,16.1c-2.9,0.8-5.7,2.1-8.2,3.8l-8.1-5.8c-1.4-1-3.3-0.8-4.4,0.5l-7.4,7.4c-1.1,1.1-1.4,2.9-0.5,4.4l5.8,8.1c-1.7,2.5-3,5.3-3.8,8.2l-9.8,1.5C3,44.6,2,46,2,47.6v8.8c0,1.6,1,3,2.3,3.2l9.8,1.5c0.8,2.9,2.1,5.7,3.8,8.2l-5.8,8.1c-1,1.4-0.8,3.3,0.5,4.4l7.4,7.4c1.1,1.1,2.9,1.4,4.4,0.5l8.1-5.8c2.5,1.7,5.3,3,8.2,3.8l1.5,9.8C42.6,95,44,96,45.6,96h8.8c1.6,0,3-1,3.2-2.3l1.5-9.8c2.9-0.8,5.7-2.1,8.2-3.8l8.1,5.8c1.4,1,3.3,0.8,4.4-0.5l7.4-7.4c1.1-1.1,1.4-2.9,0.5-4.4l-5.8-8.1c1.7-2.5,3-5.3,3.8-8.2l9.8-1.5c1.4-0.2,2.3-1.6,2.3-3.2v-8.8C98,46,97,44.6,95.6,44.2z M50,71c-11.6,0-21-9.4-21-21s9.4-21,21-21s21,9.4,21,21S61.6,71,50,71z"/>
                </svg>
                MetalGest
            </div>

            <h2 class="auth-title">Iniciar Sesión</h2>
            <p class="auth-subtitle">Accedé al sistema de gestión metalmecánica</p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" id="login-form">
                <div class="form-group">
                    <label for="username">Usuario</label>
                    <input type="text" id="username" name="username" placeholder="Tu nombre de usuario" 
                           value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="Tu contraseña" required>
                </div>

                <button type="submit" class="btn-submit">Ingresar al Sistema</button>
            </form>

            <a href="registro.php" class="auth-link">¿No tenés cuenta? Registrate acá</a>
            <a href="index.html" class="auth-link" style="margin-top: 0.5rem; color: #888;">← Volver al sitio</a>
        </div>
    </div>
</body>
</html>
