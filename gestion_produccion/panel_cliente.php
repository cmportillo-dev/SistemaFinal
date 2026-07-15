<?php
/**
 * panel_cliente.php — Dashboard del Cliente
 * 
 * Permite al cliente ver/editar su propio perfil y consultar el estado
 * de sus órdenes de producción.
 * Un cliente SOLO puede ver/modificar sus propios datos.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

requerirRol(['cliente']);

$titulo = 'Panel del Cliente';
$seccion = $_GET['seccion'] ?? 'dashboard';
$paginaActual = ($seccion === 'perfil') ? 'perfil' : (($seccion === 'ordenes') ? 'ordenes' : 'dashboard');

$db = getDB();
$id_cliente = $_SESSION['id_cliente'];
$mensaje = '';
$error = '';

// Obtener datos del cliente
$stmt = $db->prepare("SELECT * FROM clientes WHERE id_cliente = :id");
$stmt->bindValue(':id', $id_cliente, PDO::PARAM_INT);
$stmt->execute();
$cliente = $stmt->fetch();

if (!$cliente) {
    die("Error: datos del cliente no encontrados.");
}

// Procesar edición de perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $seccion === 'perfil') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $telefono  = trim($_POST['telefono'] ?? '');
    
    if (empty($nombre)) {
        $error = 'El nombre o razón social es obligatorio.';
    } else {
        $stmt = $db->prepare("UPDATE clientes SET nombre = :nombre, direccion = :direccion, telefono = :telefono 
                              WHERE id_cliente = :id");
        $stmt->bindValue(':nombre',    $nombre,    PDO::PARAM_STR);
        $stmt->bindValue(':direccion', $direccion, PDO::PARAM_STR);
        $stmt->bindValue(':telefono',  $telefono,  PDO::PARAM_STR);
        $stmt->bindValue(':id',        $id_cliente, PDO::PARAM_INT);
        $stmt->execute();
        
        // Recargar datos
        $stmt = $db->prepare("SELECT * FROM clientes WHERE id_cliente = :id");
        $stmt->bindValue(':id', $id_cliente, PDO::PARAM_INT);
        $stmt->execute();
        $cliente = $stmt->fetch();
        
        $mensaje = 'Perfil actualizado correctamente.';
    }
}

// Obtener órdenes del cliente
$stmtOrdenes = $db->prepare("SELECT op.*, p.nombre AS producto_nombre 
                              FROM ordenes_produccion op
                              LEFT JOIN productos p ON op.id_producto = p.id_producto
                              WHERE op.id_cliente = :id_cliente
                              ORDER BY op.fecha DESC");
$stmtOrdenes->bindValue(':id_cliente', $id_cliente, PDO::PARAM_INT);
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
                <p class="content-subtitle">Editá los datos de tu empresa</p>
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
                <div class="profile-avatar"><?php echo strtoupper(substr($cliente['nombre'], 0, 1)); ?></div>
                <div>
                    <div class="profile-name"><?php echo htmlspecialchars($cliente['nombre']); ?></div>
                    <div class="profile-role">Cliente Registrado</div>
                </div>
            </div>

            <form method="POST" action="panel_cliente.php?seccion=perfil">
                <div class="form-group">
                    <label for="nombre">Nombre / Razón Social *</label>
                    <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($cliente['nombre']); ?>" required>
                </div>
                <div class="form-row" style="display:grid; grid-template-columns:1fr 1fr; gap:var(--spacing-md);">
                    <div class="form-group">
                        <label for="direccion">Dirección</label>
                        <input type="text" id="direccion" name="direccion" value="<?php echo htmlspecialchars($cliente['direccion']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="telefono">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" value="<?php echo htmlspecialchars($cliente['telefono']); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Cliente desde</label>
                    <input type="text" value="<?php echo htmlspecialchars($cliente['fecha_alta']); ?>" disabled 
                           style="background:#eee; cursor:not-allowed;">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary-dash">💾 Guardar Cambios</button>
                    <a href="panel_cliente.php" class="btn btn-outline">Cancelar</a>
                </div>
            </form>
        </div>

    <?php elseif ($seccion === 'ordenes'): ?>
        <!-- MIS ÓRDENES -->
        <div class="content-header">
            <div>
                <h1 class="content-title">Mis Órdenes de Producción</h1>
                <p class="content-subtitle">Seguimiento de tus pedidos</p>
            </div>
        </div>

        <div class="table-container">
            <?php if (empty($ordenes)): ?>
                <div class="empty-state">
                    <div class="empty-icon">🏭</div>
                    <p>Todavía no tenés órdenes de producción registradas.</p>
                </div>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>N° Orden</th>
                            <th>Producto Solicitado</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ordenes as $o): ?>
                            <tr>
                                <td class="data-mono">#<?php echo $o['id_orden']; ?></td>
                                <td><?php echo htmlspecialchars($o['producto_nombre'] ?? '-'); ?></td>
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
                <h1 class="content-title">Bienvenido, <?php echo htmlspecialchars($cliente['nombre']); ?></h1>
                <p class="content-subtitle">Panel de cliente — Seguimiento de proyectos</p>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card card-blue">
                <div class="card-icon">🏭</div>
                <div class="card-value"><?php echo count($ordenes); ?></div>
                <div class="card-label">Órdenes Totales</div>
            </div>
            <div class="dashboard-card card-orange">
                <div class="card-icon">⏳</div>
                <div class="card-value"><?php echo count(array_filter($ordenes, fn($o) => in_array($o['estado'], ['pendiente', 'en_proceso']))); ?></div>
                <div class="card-label">En Producción</div>
            </div>
            <div class="dashboard-card card-green">
                <div class="card-icon">✅</div>
                <div class="card-value"><?php echo count(array_filter($ordenes, fn($o) => in_array($o['estado'], ['completado', 'terminado']))); ?></div>
                <div class="card-label">Completadas</div>
            </div>
        </div>

        <!-- Accesos rápidos -->
        <div class="dashboard-grid">
            <a href="panel_cliente.php?seccion=perfil" class="dashboard-card" style="text-decoration:none; text-align:center;">
                <div class="card-icon">🏢</div>
                <div class="card-label" style="font-weight:var(--semibold); color:var(--primary);">Datos de Facturación</div>
            </a>
            <a href="panel_cliente.php?seccion=ordenes" class="dashboard-card" style="text-decoration:none; text-align:center;">
                <div class="card-icon">📦</div>
                <div class="card-label" style="font-weight:var(--semibold); color:var(--primary);">Ver Estado de Pedidos</div>
            </a>
        </div>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
