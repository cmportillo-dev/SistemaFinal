<?php
/**
 * modules/costos/listar.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Costos de Producción';
$paginaActual = 'costos';

$db = getDB();

$porPagina = 20;
$pagina = max(1, (int)($_GET['p'] ?? 1));
$offset = ($pagina - 1) * $porPagina;

try {
    $totalRegistros = $db->query("SELECT COUNT(*) FROM costos")->fetchColumn();
    
    $stmt = $db->prepare("SELECT c.*, o.id_producto, p.nombre AS producto 
                          FROM costos c
                          LEFT JOIN ordenes_produccion o ON c.id_orden = o.id_orden
                          LEFT JOIN productos p ON o.id_producto = p.id_producto
                          ORDER BY c.id_costo DESC 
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
    if ($_GET['msg'] === 'creado') $mensaje = 'Costo registrado correctamente.';
    if ($_GET['msg'] === 'editado') $mensaje = 'Costo actualizado correctamente.';
    if ($_GET['msg'] === 'eliminado') $mensaje = 'Costo eliminado correctamente.';
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Costos de Producción</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <span>Costos</span>
            </div>
        </div>
        <a href="crear.php" class="btn btn-primary-dash">➕ Registrar Costo</a>
    </div>

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-success">✅ <?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>

    <div class="table-container">
        <div class="table-header">
            <h3 class="table-title">Historial de Costos (<?php echo $totalRegistros; ?>)</h3>
        </div>

        <?php if (empty($registros)): ?>
            <div class="empty-state">
                <div class="empty-icon">💰</div>
                <p>No se registraron costos de producción.</p>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID Costo</th>
                        <th>N° Orden</th>
                        <th>Producto</th>
                        <th>Mano Obra</th>
                        <th>Materiales</th>
                        <th>Indirectos</th>
                        <th>Costo Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registros as $row): ?>
                        <tr>
                            <td class="data-mono"><?php echo $row['id_costo']; ?></td>
                            <td class="data-mono">#<?php echo $row['id_orden']; ?></td>
                            <td><?php echo htmlspecialchars($row['producto'] ?? '-'); ?></td>
                            <td class="data-mono">$<?php echo number_format($row['mano_obra'], 2); ?></td>
                            <td class="data-mono">$<?php echo number_format($row['costo_materiales'], 2); ?></td>
                            <td class="data-mono">$<?php echo number_format($row['costos_indirectos'], 2); ?></td>
                            <td class="data-mono" style="font-weight:var(--bold); color:var(--primary);">
                                $<?php echo number_format($row['costo_total'], 2); ?>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="editar.php?id=<?php echo $row['id_costo']; ?>" class="btn btn-sm btn-outline">✏️ Editar</a>
                                    <a href="eliminar.php?id=<?php echo $row['id_costo']; ?>" class="btn btn-sm btn-danger">🗑️</a>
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
