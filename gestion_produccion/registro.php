<?php
/**
 * registro.php — Registro de nuevos empleados y clientes
 * 
 * Flujo transaccional:
 * 1. El usuario elige su rol (empleado o cliente)
 * 2. Completa los campos correspondientes
 * 3. Se inserta primero en empleados/clientes, luego en usuarios
 * 4. Todo dentro de una transacción para garantizar integridad
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

// Si ya está logueado, redirigir
if (estaLogueado()) {
    $rol = rolActual();
    if ($rol === 'admin')    header('Location: panel_admin.php');
    elseif ($rol === 'empleado') header('Location: panel_empleado.php');
    elseif ($rol === 'cliente')  header('Location: panel_cliente.php');
    exit;
}

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rol      = trim($_POST['rol'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';
    
    // Validaciones generales
    if (!in_array($rol, ['empleado', 'cliente'])) {
        $error = 'Seleccioná un rol válido (Empleado o Cliente).';
    } elseif (empty($username) || strlen($username) < 3) {
        $error = 'El nombre de usuario debe tener al menos 3 caracteres.';
    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } elseif ($password !== $password2) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        try {
            $db = getDB();
            
            // Verificar que el username no exista
            $stmt = $db->prepare("SELECT id_usuario FROM usuarios WHERE username = :username LIMIT 1");
            $stmt->bindValue(':username', $username, PDO::PARAM_STR);
            $stmt->execute();
            
            if ($stmt->fetch()) {
                $error = 'Ese nombre de usuario ya está en uso. Elegí otro.';
            } else {
                // Iniciar transacción
                $db->beginTransaction();
                
                $hashPassword = password_hash($password, PASSWORD_DEFAULT);
                $id_empleado = null;
                $id_cliente  = null;
                
                if ($rol === 'empleado') {
                    $nombre = trim($_POST['emp_nombre'] ?? '');
                    $puesto = trim($_POST['emp_puesto'] ?? '');
                    $turno  = trim($_POST['emp_turno'] ?? '');
                    
                    if (empty($nombre) || empty($puesto) || empty($turno)) {
                        throw new Exception('Completá todos los campos del empleado.');
                    }
                    
                    // Insertar en empleados
                    $stmt = $db->prepare("INSERT INTO empleados (nombre, puesto, turno, fecha_alta) 
                                          VALUES (:nombre, :puesto, :turno, CURDATE())");
                    $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
                    $stmt->bindValue(':puesto', $puesto, PDO::PARAM_STR);
                    $stmt->bindValue(':turno',  $turno,  PDO::PARAM_STR);
                    $stmt->execute();
                    
                    $id_empleado = $db->lastInsertId();
                    
                } else {
                    // Cliente
                    $nombre    = trim($_POST['cli_nombre'] ?? '');
                    $direccion = trim($_POST['cli_direccion'] ?? '');
                    $telefono  = trim($_POST['cli_telefono'] ?? '');
                    
                    if (empty($nombre)) {
                        throw new Exception('El nombre del cliente es obligatorio.');
                    }
                    
                    // Insertar en clientes
                    $stmt = $db->prepare("INSERT INTO clientes (nombre, direccion, telefono, fecha_alta) 
                                          VALUES (:nombre, :direccion, :telefono, CURDATE())");
                    $stmt->bindValue(':nombre',    $nombre,    PDO::PARAM_STR);
                    $stmt->bindValue(':direccion',  $direccion, PDO::PARAM_STR);
                    $stmt->bindValue(':telefono',   $telefono,  PDO::PARAM_STR);
                    $stmt->execute();
                    
                    $id_cliente = $db->lastInsertId();
                }
                
                // Insertar en usuarios
                $stmt = $db->prepare("INSERT INTO usuarios (username, password_hash, rol, id_empleado, id_cliente, estado, fecha_registro) 
                                      VALUES (:username, :password_hash, :rol, :id_empleado, :id_cliente, 'activo', NOW())");
                $stmt->bindValue(':username',      $username,     PDO::PARAM_STR);
                $stmt->bindValue(':password_hash',  $hashPassword, PDO::PARAM_STR);
                $stmt->bindValue(':rol',            $rol,          PDO::PARAM_STR);
                $stmt->bindValue(':id_empleado',    $id_empleado,  $id_empleado ? PDO::PARAM_INT : PDO::PARAM_NULL);
                $stmt->bindValue(':id_cliente',     $id_cliente,   $id_cliente  ? PDO::PARAM_INT : PDO::PARAM_NULL);
                $stmt->execute();
                
                $db->commit();
                $exito = '¡Registro exitoso! Ya podés iniciar sesión.';
            }
        } catch (Exception $e) {
            if (isset($db) && $db->inTransaction()) {
                $db->rollBack();
            }
            $error = $e->getMessage() ?: 'Error al registrar. Intentá nuevamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro | MetalGest</title>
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
        <div class="auth-card auth-card-wide">
            <!-- Logo y marca -->
            <div class="auth-brand">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">
                    <path d="M95.6,44.2l-9.8-1.5c-0.8-2.9-2.1-5.7-3.8-8.2l5.8-8.1c1-1.4,0.8-3.3-0.5-4.4l-7.4-7.4c-1.1-1.1-2.9-1.4-4.4-0.5l-8.1,5.8c-2.5-1.7-5.3-3-8.2-3.8l-1.5-9.8C57.4,5,56,4,54.4,4h-8.8c-1.6,0-3,1-3.2,2.3L41,16.1c-2.9,0.8-5.7,2.1-8.2,3.8l-8.1-5.8c-1.4-1-3.3-0.8-4.4,0.5l-7.4,7.4c-1.1,1.1-1.4,2.9-0.5,4.4l5.8,8.1c-1.7,2.5-3,5.3-3.8,8.2l-9.8,1.5C3,44.6,2,46,2,47.6v8.8c0,1.6,1,3,2.3,3.2l9.8,1.5c0.8,2.9,2.1,5.7,3.8,8.2l-5.8,8.1c-1,1.4-0.8,3.3,0.5,4.4l7.4,7.4c1.1,1.1,2.9,1.4,4.4,0.5l8.1-5.8c2.5,1.7,5.3,3,8.2,3.8l1.5,9.8C42.6,95,44,96,45.6,96h8.8c1.6,0,3-1,3.2-2.3l1.5-9.8c2.9-0.8,5.7-2.1,8.2-3.8l8.1,5.8c1.4,1,3.3,0.8,4.4-0.5l7.4-7.4c1.1-1.1,1.4-2.9,0.5-4.4l-5.8-8.1c1.7-2.5,3-5.3,3.8-8.2l9.8-1.5c1.4-0.2,2.3-1.6,2.3-3.2v-8.8C98,46,97,44.6,95.6,44.2z M50,71c-11.6,0-21-9.4-21-21s9.4-21,21-21s21,9.4,21,21S61.6,71,50,71z"/>
                </svg>
                MetalGest
            </div>

            <h2 class="auth-title">Crear Cuenta</h2>
            <p class="auth-subtitle">Registrate como empleado o cliente del sistema</p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if (!empty($exito)): ?>
                <div class="alert alert-success">✅ <?php echo htmlspecialchars($exito); ?></div>
                <a href="login.php" class="btn-submit" style="display:block; text-align:center; text-decoration:none; margin-top:1rem;">Ir a Iniciar Sesión</a>
            <?php else: ?>

            <form method="POST" action="registro.php" id="registro-form">
                <!-- Selector de rol -->
                <label style="margin-bottom: 0.5rem; display: block;">Tipo de cuenta *</label>
                <div class="role-selector">
                    <div class="role-option <?php echo (($_POST['rol'] ?? '') === 'empleado') ? 'active' : ''; ?>" 
                         data-rol="empleado" onclick="seleccionarRol('empleado')">
                        <span class="role-icon">👷</span>
                        <span class="role-name">Empleado</span>
                        <span class="role-desc">Operador de producción</span>
                    </div>
                    <div class="role-option <?php echo (($_POST['rol'] ?? '') === 'cliente') ? 'active' : ''; ?>" 
                         data-rol="cliente" onclick="seleccionarRol('cliente')">
                        <span class="role-icon">🏢</span>
                        <span class="role-name">Cliente</span>
                        <span class="role-desc">Solicitante de servicios</span>
                    </div>
                </div>
                <input type="hidden" name="rol" id="rol-input" value="<?php echo htmlspecialchars($_POST['rol'] ?? ''); ?>">

                <!-- Campos de empleado -->
                <div id="campos-empleado" class="role-fields <?php echo (($_POST['rol'] ?? '') === 'empleado') ? 'active' : ''; ?>">
                    <div class="form-group">
                        <label for="emp_nombre">Nombre Completo *</label>
                        <input type="text" id="emp_nombre" name="emp_nombre" placeholder="Ej: Juan Pérez" 
                               value="<?php echo htmlspecialchars($_POST['emp_nombre'] ?? ''); ?>">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="emp_puesto">Puesto *</label>
                            <input type="text" id="emp_puesto" name="emp_puesto" placeholder="Ej: Tornero" 
                                   value="<?php echo htmlspecialchars($_POST['emp_puesto'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="emp_turno">Turno *</label>
                            <select id="emp_turno" name="emp_turno">
                                <option value="">Seleccioná...</option>
                                <option value="Mañana" <?php echo (($_POST['emp_turno'] ?? '') === 'Mañana') ? 'selected' : ''; ?>>Mañana</option>
                                <option value="Tarde" <?php echo (($_POST['emp_turno'] ?? '') === 'Tarde') ? 'selected' : ''; ?>>Tarde</option>
                                <option value="Noche" <?php echo (($_POST['emp_turno'] ?? '') === 'Noche') ? 'selected' : ''; ?>>Noche</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Campos de cliente -->
                <div id="campos-cliente" class="role-fields <?php echo (($_POST['rol'] ?? '') === 'cliente') ? 'active' : ''; ?>">
                    <div class="form-group">
                        <label for="cli_nombre">Nombre / Razón Social *</label>
                        <input type="text" id="cli_nombre" name="cli_nombre" placeholder="Ej: Metalúrgica del Sur S.A." 
                               value="<?php echo htmlspecialchars($_POST['cli_nombre'] ?? ''); ?>">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cli_direccion">Dirección</label>
                            <input type="text" id="cli_direccion" name="cli_direccion" placeholder="Ej: Av. Industrial 1234" 
                                   value="<?php echo htmlspecialchars($_POST['cli_direccion'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="cli_telefono">Teléfono</label>
                            <input type="tel" id="cli_telefono" name="cli_telefono" placeholder="+595 900 000000" 
                                   value="<?php echo htmlspecialchars($_POST['cli_telefono'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <!-- Credenciales -->
                <div id="campos-credenciales" class="role-fields <?php echo !empty($_POST['rol']) ? 'active' : ''; ?>">
                    <hr style="border: none; border-top: 1px solid var(--border); margin: var(--spacing-md) 0;">
                    <div class="form-group">
                        <label for="username">Nombre de Usuario *</label>
                        <input type="text" id="username" name="username" placeholder="Elegí un usuario único" 
                               value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" minlength="3">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Contraseña * (mín. 6 caracteres)</label>
                            <input type="password" id="password" name="password" placeholder="••••••" minlength="6">
                        </div>
                        <div class="form-group">
                            <label for="password2">Confirmar Contraseña *</label>
                            <input type="password" id="password2" name="password2" placeholder="••••••">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit" id="btn-registro" style="display: none;">Crear Cuenta</button>
            </form>

            <?php endif; ?>

            <a href="login.php" class="auth-link">¿Ya tenés cuenta? Iniciá sesión</a>
            <a href="index.html" class="auth-link" style="margin-top: 0.5rem; color: #888;">← Volver al sitio</a>
        </div>
    </div>

    <script>
        // Manejo del selector de rol y campos dinámicos
        function seleccionarRol(rol) {
            // Actualizar input hidden
            document.getElementById('rol-input').value = rol;
            
            // Actualizar clases visuales del selector
            document.querySelectorAll('.role-option').forEach(opt => {
                opt.classList.toggle('active', opt.dataset.rol === rol);
            });
            
            // Mostrar/ocultar campos según rol
            document.getElementById('campos-empleado').classList.toggle('active', rol === 'empleado');
            document.getElementById('campos-cliente').classList.toggle('active', rol === 'cliente');
            document.getElementById('campos-credenciales').classList.add('active');
            
            // Mostrar botón de registro
            document.getElementById('btn-registro').style.display = 'block';
        }
    </script>
</body>
</html>
