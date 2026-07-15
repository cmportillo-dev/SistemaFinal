<?php
/**
 * modules/ordenes_produccion/listar.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Órdenes de Producción';
$paginaActual = 'ordenes_produccion';

$db = getDB();

$porPagina = 20;
$pagina = max(1, (int)($_GET['p'] ?? 1));
$offset = ($pagina - 1) * $porPagina;

try {
    $totalRegistros = $db->query("SELECT COUNT(*) FROM ordenes_produccion")->fetchColumn();
    
    $stmt = $db->prepare("SELECT o.*, p.nombre AS producto, e.nombre AS empleado, c.nombre AS cliente 
                          FROM ordenes_produccion o
                          LEFT JOIN productos p ON o.id_producto = p.id_producto
                          LEFT JOIN empleados e ON o.id_empleado = e.id_empleado
                          LEFT JOIN clientes c ON o.id_cliente = c.id_cliente
                          ORDER BY o.fecha DESC 
                          LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $porPagina, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    
    $registros = $stmt->fetchAll();
    $totalPaginas = ceil($totalRegistros / $porPagina);
} catch (PDOException $e) {
    die("Error al consultar: " . $e->getMessage());
}

$mensaje = '';
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'creado') $mensaje = 'Orden creada correctamente.';
    if ($_GET['msg'] === 'editado') $mensaje = 'Orden actualizada correctamente.';
    if ($_GET['msg'] === 'eliminado') $mensaje = 'Orden eliminada correctamente.';
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Órdenes de Producción</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <span>Órdenes de Producción</span>
            </div>
        </div>
        <a href="crear.php" class="btn btn-primary-dash">➕ Nueva Orden</a>
    </div>

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-success">✅ <?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['error']) && $_GET['error'] === 'integridad'): ?>
        <div class="alert alert-warning">⚠️ No se puede eliminar la orden porque tiene detalles de producción, consumos o costos asociados.</div>
    <?php endif; ?>

    <div class="table-container">
        <div class="table-header">
            <h3 class="table-title">Lista de Órdenes (<?php echo $totalRegistros; ?>)</h3>
        </div>

        <?php if (empty($registros)): ?>
            <div class="empty-state">
                <div class="empty-icon">🏭</div>
                <p>No se encontraron órdenes de producción.</p>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>N° Orden</th>
                        <th>Producto</th>
                        <th>Empleado Asignado</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registros as $row): ?>
                        <tr>
                            <td class="data-mono">#<?php echo $row['id_orden']; ?></td>
                            <td style="font-weight:var(--semibold);"><?php echo htmlspecialchars($row['producto'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['empleado'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['cliente'] ?? '-'); ?></td>
                            <td class="data-mono"><?php echo htmlspecialchars($row['fecha']); ?></td>
                            <td>
                                <?php
                                $estadoClase = 'status-pendiente';
                                if ($row['estado'] === 'completado' || $row['estado'] === 'terminado') $estadoClase = 'status-completado';
                                elseif ($row['estado'] === 'en_proceso') $estadoClase = 'status-proceso';
                                elseif ($row['estado'] === 'cancelado') $estadoClase = 'status-cancelado';
                                ?>
                                <span class="status-badge <?php echo $estadoClase; ?>">
                                    <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $row['estado']))); ?>
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="editar.php?id=<?php echo $row['id_orden']; ?>" class="btn btn-sm btn-outline">✏️ Editar</a>
                                    <a href="eliminar.php?id=<?php echo $row['id_orden']; ?>" class="btn btn-sm btn-danger">🗑️</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php if ($totalPaginas > 1): ?>
                <div class="pagination">
                    <?php if ($pagina > 1): ?>
                        <a href="?p=<?php echo $pagina - 1; ?>">&laquo;</a>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                        <a href="?p=<?php echo $i; ?>" class="<?php echo $i === $pagina ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    <?php if ($pagina < $totalPaginas): ?>
                        <a href="?p=<?php echo $pagina + 1; ?>">&raquo;</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
