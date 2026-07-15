<?php
/**
 * modules/detalle_produccion/listar.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Detalle de Producción';
$paginaActual = 'detalle_produccion';

$db = getDB();

$porPagina = 20;
$pagina = max(1, (int)($_GET['p'] ?? 1));
$offset = ($pagina - 1) * $porPagina;

try {
    $totalRegistros = $db->query("SELECT COUNT(*) FROM detalle_produccion")->fetchColumn();
    
    $stmt = $db->prepare("SELECT d.*, m.nombre AS maquina 
                          FROM detalle_produccion d
                          LEFT JOIN maquinas m ON d.id_maquina = m.id_maquina
                          ORDER BY d.id_detalle DESC 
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
    if ($_GET['msg'] === 'creado') $mensaje = 'Detalle agregado correctamente.';
    if ($_GET['msg'] === 'editado') $mensaje = 'Detalle actualizado correctamente.';
    if ($_GET['msg'] === 'eliminado') $mensaje = 'Detalle eliminado correctamente.';
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Detalle de Producción</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <span>Detalle de Producción</span>
            </div>
        </div>
        <a href="crear.php" class="btn btn-primary-dash">➕ Nuevo Detalle</a>
    </div>

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-success">✅ <?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>

    <div class="table-container">
        <div class="table-header">
            <h3 class="table-title">Lista de Detalles (<?php echo $totalRegistros; ?>)</h3>
        </div>

        <?php if (empty($registros)): ?>
            <div class="empty-state">
                <div class="empty-icon">⚙️</div>
                <p>No se encontraron detalles de producción.</p>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID Detalle</th>
                        <th>N° Orden</th>
                        <th>Máquina</th>
                        <th>Tiempo Trabajado</th>
                        <th>Cant. Producida</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registros as $row): ?>
                        <tr>
                            <td class="data-mono"><?php echo $row['id_detalle']; ?></td>
                            <td class="data-mono">#<?php echo $row['id_orden']; ?></td>
                            <td><?php echo htmlspecialchars($row['maquina'] ?? '-'); ?></td>
                            <td class="data-mono"><?php echo $row['tiempo_trabajo']; ?> hrs</td>
                            <td class="data-mono"><?php echo $row['cantidad_producida']; ?></td>
                            <td>
                                <div class="table-actions">
                                    <a href="editar.php?id=<?php echo $row['id_detalle']; ?>" class="btn btn-sm btn-outline">✏️ Editar</a>
                                    <a href="eliminar.php?id=<?php echo $row['id_detalle']; ?>" class="btn btn-sm btn-danger">🗑️</a>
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
