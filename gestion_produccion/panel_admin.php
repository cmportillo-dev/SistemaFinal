<?php
/**
 * panel_admin.php — Dashboard del Administrador
 * 
 * Acceso total a todos los módulos del sistema.
 * Muestra tarjetas de resumen y gestión de usuarios.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

requerirRol(['admin']);

$titulo = 'Panel de Administración';
$paginaActual = 'dashboard';

$db = getDB();

// Obtener conteos para las tarjetas de resumen
try {
    $totalEmpleados = $db->query("SELECT COUNT(*) FROM empleados")->fetchColumn();
    $totalClientes  = $db->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
    
    // Órdenes activas (pendientes + en proceso)
    $stmt = $db->query("SELECT COUNT(*) FROM ordenes_produccion WHERE estado IN ('pendiente', 'en_proceso')");
    $ordenesActivas = $stmt->fetchColumn();
    
    // Materiales con stock bajo
    $stmt = $db->query("SELECT COUNT(*) FROM materiales WHERE stock_actual <= stock_minimo");
    $stockBajo = $stmt->fetchColumn();
    
    // Lista de usuarios para gestión
    $stmtUsuarios = $db->query("SELECT u.id_usuario, u.username, u.rol, u.estado, u.fecha_registro,
                                       COALESCE(e.nombre, c.nombre, '-') AS nombre_real
                                FROM usuarios u
                                LEFT JOIN empleados e ON u.id_empleado = e.id_empleado
                                LEFT JOIN clientes c ON u.id_cliente = c.id_cliente
                                ORDER BY u.fecha_registro DESC");
    $usuarios = $stmtUsuarios->fetchAll();
} catch (PDOException $e) {
    $totalEmpleados = 0;
    $totalClientes = 0;
    $ordenesActivas = 0;
    $stockBajo = 0;
    $usuarios = [];
}

// Procesar activar/desactivar usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion_usuario'])) {
    $idUsuario = (int)($_POST['id_usuario'] ?? 0);
    $accion = $_POST['accion_usuario'];
    
    if ($idUsuario > 0 && in_array($accion, ['activar', 'desactivar'])) {
        $nuevoEstado = ($accion === 'activar') ? 'activo' : 'inactivo';
        $stmt = $db->prepare("UPDATE usuarios SET estado = :estado WHERE id_usuario = :id");
        $stmt->bindValue(':estado', $nuevoEstado, PDO::PARAM_STR);
        $stmt->bindValue(':id', $idUsuario, PDO::PARAM_INT);
        $stmt->execute();
        
        header('Location: panel_admin.php?msg=usuario_actualizado');
        exit;
    }
}

$mensaje = '';
if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'usuario_actualizado':
            $mensaje = 'Estado del usuario actualizado correctamente.';
            break;
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Dashboard Administrativo</h1>
            <p class="content-subtitle">Bienvenido, <?php echo htmlspecialchars($_SESSION['username']); ?> — Vista general del sistema</p>
        </div>
        <a href="index.html" class="btn btn-outline" target="_blank">🌐 Ver Sitio Web</a>
    </div>

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-success">✅ <?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>

    <!-- Tarjetas de resumen -->
    <div class="dashboard-grid">
        <div class="dashboard-card card-blue">
            <div class="card-icon">👷</div>
            <div class="card-value"><?php echo $totalEmpleados; ?></div>
            <div class="card-label">Empleados Registrados</div>
        </div>
        <div class="dashboard-card card-green">
            <div class="card-icon">🏢</div>
            <div class="card-value"><?php echo $totalClientes; ?></div>
            <div class="card-label">Clientes Registrados</div>
        </div>
        <div class="dashboard-card card-orange">
            <div class="card-icon">🏭</div>
            <div class="card-value"><?php echo $ordenesActivas; ?></div>
            <div class="card-label">Órdenes Activas</div>
        </div>
        <div class="dashboard-card card-red">
            <div class="card-icon">⚠️</div>
            <div class="card-value"><?php echo $stockBajo; ?></div>
            <div class="card-label">Materiales Stock Bajo</div>
        </div>
    </div>

    <!-- Accesos rápidos -->
    <div class="dashboard-grid" style="margin-bottom: var(--spacing-md);">
        <a href="modules/empleados/listar.php" class="dashboard-card" style="text-decoration:none; text-align:center;">
            <div class="card-icon">👷</div>
            <div class="card-label" style="font-weight:var(--semibold); color:var(--primary);">Gestionar Empleados</div>
        </a>
        <a href="modules/clientes/listar.php" class="dashboard-card" style="text-decoration:none; text-align:center;">
            <div class="card-icon">🏢</div>
            <div class="card-label" style="font-weight:var(--semibold); color:var(--primary);">Gestionar Clientes</div>
        </a>
        <a href="modules/productos/listar.php" class="dashboard-card" style="text-decoration:none; text-align:center;">
            <div class="card-icon">📦</div>
            <div class="card-label" style="font-weight:var(--semibold); color:var(--primary);">Gestionar Productos</div>
        </a>
        <a href="modules/materiales/listar.php" class="dashboard-card" style="text-decoration:none; text-align:center;">
            <div class="card-icon">🔩</div>
            <div class="card-label" style="font-weight:var(--semibold); color:var(--primary);">Gestionar Materiales</div>
        </a>
    </div>

    <!-- Gestión de Usuarios -->
    <div class="table-container">
        <div class="table-header">
            <h3 class="table-title">👥 Gestión de Usuarios del Sistema</h3>
        </div>
        
        <?php if (empty($usuarios)): ?>
            <div class="empty-state">
                <div class="empty-icon">👤</div>
                <p>No hay usuarios registrados todavía.</p>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Nombre Real</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Fecha Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td class="data-mono"><?php echo $u['id_usuario']; ?></td>
                            <td><?php echo htmlspecialchars($u['username']); ?></td>
                            <td><?php echo htmlspecialchars($u['nombre_real']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $u['rol'] === 'empleado' ? 'proceso' : 'completado'; ?>">
                                    <?php echo htmlspecialchars(ucfirst($u['rol'])); ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge status-<?php echo $u['estado'] === 'activo' ? 'activo' : 'inactivo'; ?>">
                                    <?php echo htmlspecialchars(ucfirst($u['estado'])); ?>
                                </span>
                            </td>
                            <td class="data-mono"><?php echo htmlspecialchars($u['fecha_registro']); ?></td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="id_usuario" value="<?php echo $u['id_usuario']; ?>">
                                    <?php if ($u['estado'] === 'activo'): ?>
                                        <button type="submit" name="accion_usuario" value="desactivar" class="btn btn-sm btn-warning"
                                                onclick="return confirm('¿Desactivar este usuario?')">
                                            Desactivar
                                        </button>
                                    <?php else: ?>
                                        <button type="submit" name="accion_usuario" value="activar" class="btn btn-sm btn-success">
                                            Activar
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
