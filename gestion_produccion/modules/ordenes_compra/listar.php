<?php
/**
 * modules/ordenes_compra/listar.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Órdenes de Compra';
$paginaActual = 'ordenes_compra';

$db = getDB();

$porPagina = 20;
$pagina = max(1, (int)($_GET['p'] ?? 1));
$offset = ($pagina - 1) * $porPagina;

try {
    $totalRegistros = $db->query("SELECT COUNT(*) FROM ordenes_compra")->fetchColumn();
    
    $stmt = $db->prepare("SELECT o.*, p.nombre AS proveedor 
                          FROM ordenes_compra o
                          LEFT JOIN proveedores p ON o.id_proveedor = p.id_proveedor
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
    if ($_GET['msg'] === 'creado') $mensaje = 'Orden de compra creada correctamente.';
    if ($_GET['msg'] === 'editado') $mensaje = 'Orden actualizada correctamente.';
    if ($_GET['msg'] === 'eliminado') $mensaje = 'Orden eliminada correctamente.';
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Órdenes de Compra</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <span>Órdenes de Compra</span>
            </div>
        </div>
        <a href="crear.php" class="btn btn-primary-dash">➕ Nueva Orden</a>
    </div>

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-success">✅ <?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['error']) && $_GET['error'] === 'integridad'): ?>
        <div class="alert alert-warning">⚠️ No se puede eliminar la orden porque tiene detalles de compra asociados.</div>
    <?php endif; ?>

    <div class="table-container">
        <div class="table-header">
            <h3 class="table-title">Lista de Órdenes de Compra (<?php echo $totalRegistros; ?>)</h3>
        </div>

        <?php if (empty($registros)): ?>
            <div class="empty-state">
                <div class="empty-icon">🛒</div>
                <p>No se encontraron órdenes de compra.</p>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>N° Orden</th>
                        <th>Proveedor</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registros as $row): ?>
                        <tr>
                            <td class="data-mono">#<?php echo $row['id_compra']; ?></td>
                            <td style="font-weight:var(--semibold);"><?php echo htmlspecialchars($row['proveedor'] ?? '-'); ?></td>
                            <td class="data-mono"><?php echo htmlspecialchars($row['fecha']); ?></td>
                            <td>
                                <?php
                                $estadoClase = 'status-pendiente';
                                if ($row['estado'] === 'completado' || $row['estado'] === 'recibido') $estadoClase = 'status-completado';
                                elseif ($row['estado'] === 'en_proceso') $estadoClase = 'status-proceso';
                                elseif ($row['estado'] === 'cancelado') $estadoClase = 'status-cancelado';
                                ?>
                                <span class="status-badge <?php echo $estadoClase; ?>">
                                    <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $row['estado']))); ?>
                                </span>
                            </td>
                            <td class="data-mono" style="font-weight:var(--bold);">
                                $<?php echo number_format($row['total'], 2); ?>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="editar.php?id=<?php echo $row['id_compra']; ?>" class="btn btn-sm btn-outline">✏️ Editar</a>
                                    <a href="eliminar.php?id=<?php echo $row['id_compra']; ?>" class="btn btn-sm btn-danger">🗑️</a>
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
