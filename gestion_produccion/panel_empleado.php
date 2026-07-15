<?php
/**
 * panel_empleado.php — Dashboard del Empleado
 * 
 * Permite ver/editar su propio perfil y consultar sus órdenes de producción.
 * Un empleado SOLO puede ver/modificar sus propios datos.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

requerirRol(['empleado']);

$titulo = 'Panel del Empleado';
$seccion = $_GET['seccion'] ?? 'dashboard';
$paginaActual = ($seccion === 'perfil') ? 'perfil' : (($seccion === 'ordenes') ? 'ordenes' : 'dashboard');

$db = getDB();
$id_empleado = $_SESSION['id_empleado'];
$mensaje = '';
$error = '';

// Obtener datos del empleado
$stmt = $db->prepare("SELECT * FROM empleados WHERE id_empleado = :id");
$stmt->bindValue(':id', $id_empleado, PDO::PARAM_INT);
$stmt->execute();
$empleado = $stmt->fetch();

if (!$empleado) {
    die("Error: datos del empleado no encontrados.");
}

// Procesar edición de perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $seccion === 'perfil') {
    $nombre = trim($_POST['nombre'] ?? '');
    $puesto = trim($_POST['puesto'] ?? '');
    $turno  = trim($_POST['turno'] ?? '');
    
    if (empty($nombre) || empty($puesto) || empty($turno)) {
        $error = 'Todos los campos son obligatorios.';
    } else {
        $stmt = $db->prepare("UPDATE empleados SET nombre = :nombre, puesto = :puesto, turno = :turno 
                              WHERE id_empleado = :id");
        $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
        $stmt->bindValue(':puesto', $puesto, PDO::PARAM_STR);
        $stmt->bindValue(':turno',  $turno,  PDO::PARAM_STR);
        $stmt->bindValue(':id', $id_empleado, PDO::PARAM_INT);
        $stmt->execute();
        
        // Recargar datos
        $stmt = $db->prepare("SELECT * FROM empleados WHERE id_empleado = :id");
        $stmt->bindValue(':id', $id_empleado, PDO::PARAM_INT);
        $stmt->execute();
        $empleado = $stmt->fetch();
        
        $mensaje = 'Perfil actualizado correctamente.';
    }
}

// Obtener órdenes del empleado
$stmtOrdenes = $db->prepare("SELECT op.*, p.nombre AS producto_nombre, c.nombre AS cliente_nombre 
                              FROM ordenes_produccion op
                              LEFT JOIN productos p ON op.id_producto = p.id_producto
                              LEFT JOIN clientes c ON op.id_cliente = c.id_cliente
                              WHERE op.id_empleado = :id_empleado
                              ORDER BY op.fecha DESC");
$stmtOrdenes->bindValue(':id_empleado', $id_empleado, PDO::PARAM_INT);
$stmtOrdenes->execute();
$ordenes = $stmtOrdenes->fetchAll();

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>

<main class="main-content">
    <?php if ($seccion === 'perfil'): ?>
        <!-- EDITAR PERFIL -->
        <div class="content-header">
            <div>
                <h1 class="content-title">Mi Perfil</h1>
                <p class="content-subtitle">Editá tus datos personales</p>
            </div>
        </div>

        <?php if (!empty($mensaje)): ?>
            <div class="alert alert-success">✅ <?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar"><?php echo strtoupper(substr($empleado['nombre'], 0, 1)); ?></div>
                <div>
                    <div class="profile-name"><?php echo htmlspecialchars($empleado['nombre']); ?></div>
                    <div class="profile-role">Empleado — <?php echo htmlspecialchars($empleado['puesto']); ?></div>
                </div>
            </div>

            <form method="POST" action="panel_empleado.php?seccion=perfil">
                <div class="form-group">
                    <label for="nombre">Nombre Completo *</label>
                    <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($empleado['nombre']); ?>" required>
                </div>
                <div class="form-row" style="display:grid; grid-template-columns:1fr 1fr; gap:var(--spacing-md);">
                    <div class="form-group">
                        <label for="puesto">Puesto *</label>
                        <input type="text" id="puesto" name="puesto" value="<?php echo htmlspecialchars($empleado['puesto']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="turno">Turno *</label>
                        <select id="turno" name="turno" required>
                            <option value="Mañana" <?php echo $empleado['turno'] === 'Mañana' ? 'selected' : ''; ?>>Mañana</option>
                            <option value="Tarde" <?php echo $empleado['turno'] === 'Tarde' ? 'selected' : ''; ?>>Tarde</option>
                            <option value="Noche" <?php echo $empleado['turno'] === 'Noche' ? 'selected' : ''; ?>>Noche</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Fecha de Alta</label>
                    <input type="text" value="<?php echo htmlspecialchars($empleado['fecha_alta']); ?>" disabled 
                           style="background:#eee; cursor:not-allowed;">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary-dash">💾 Guardar Cambios</button>
                    <a href="panel_empleado.php" class="btn btn-outline">Cancelar</a>
                </div>
            </form>
        </div>

    <?php elseif ($seccion === 'ordenes'): ?>
        <!-- MIS ÓRDENES -->
        <div class="content-header">
            <div>
                <h1 class="content-title">Mis Órdenes de Producción</h1>
                <p class="content-subtitle">Órdenes asignadas a tu cuenta</p>
            </div>
        </div>

        <div class="table-container">
            <?php if (empty($ordenes)): ?>
                <div class="empty-state">
                    <div class="empty-icon">🏭</div>
                    <p>No tenés órdenes de producción asignadas.</p>
                </div>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>N° Orden</th>
                            <th>Producto</th>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ordenes as $o): ?>
                            <tr>
                                <td class="data-mono">#<?php echo $o['id_orden']; ?></td>
                                <td><?php echo htmlspecialchars($o['producto_nombre'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($o['cliente_nombre'] ?? '-'); ?></td>
                                <td class="data-mono"><?php echo htmlspecialchars($o['fecha']); ?></td>
                                <td>
                                    <?php
                                    $estadoClase = 'status-pendiente';
                                    if ($o['estado'] === 'completado' || $o['estado'] === 'terminado') $estadoClase = 'status-completado';
                                    elseif ($o['estado'] === 'en_proceso') $estadoClase = 'status-proceso';
                                    elseif ($o['estado'] === 'cancelado') $estadoClase = 'status-cancelado';
                                    ?>
                                    <span class="status-badge <?php echo $estadoClase; ?>">
                                        <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $o['estado']))); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <!-- DASHBOARD PRINCIPAL -->
        <div class="content-header">
            <div>
                <h1 class="content-title">Bienvenido, <?php echo htmlspecialchars($empleado['nombre']); ?></h1>
                <p class="content-subtitle">Panel del empleado — <?php echo htmlspecialchars($empleado['puesto']); ?> (Turno <?php echo htmlspecialchars($empleado['turno']); ?>)</p>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card card-blue">
                <div class="card-icon">🏭</div>
                <div class="card-value"><?php echo count($ordenes); ?></div>
                <div class="card-label">Órdenes Asignadas</div>
            </div>
            <div class="dashboard-card card-green">
                <div class="card-icon">✅</div>
                <div class="card-value"><?php echo count(array_filter($ordenes, fn($o) => in_array($o['estado'], ['completado', 'terminado']))); ?></div>
                <div class="card-label">Órdenes Completadas</div>
            </div>
            <div class="dashboard-card card-orange">
                <div class="card-icon">⏳</div>
                <div class="card-value"><?php echo count(array_filter($ordenes, fn($o) => $o['estado'] === 'en_proceso')); ?></div>
                <div class="card-label">En Proceso</div>
            </div>
        </div>

        <!-- Accesos rápidos -->
        <div class="dashboard-grid">
            <a href="panel_empleado.php?seccion=perfil" class="dashboard-card" style="text-decoration:none; text-align:center;">
                <div class="card-icon">👤</div>
                <div class="card-label" style="font-weight:var(--semibold); color:var(--primary);">Editar Mi Perfil</div>
            </a>
            <a href="panel_empleado.php?seccion=ordenes" class="dashboard-card" style="text-decoration:none; text-align:center;">
                <div class="card-icon">🏭</div>
                <div class="card-label" style="font-weight:var(--semibold); color:var(--primary);">Ver Mis Órdenes</div>
            </a>
        </div>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
