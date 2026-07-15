<?php
/**
 * modules/productos/listar.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Gestión de Productos';
$paginaActual = 'productos';

$db = getDB();
$busqueda = $_GET['q'] ?? '';

// Paginación
$porPagina = 20;
$pagina = max(1, (int)($_GET['p'] ?? 1));
$offset = ($pagina - 1) * $porPagina;

try {
    if (!empty($busqueda)) {
        $stmtTotal = $db->prepare("SELECT COUNT(*) FROM productos WHERE nombre LIKE :q");
        $stmtTotal->execute([':q' => "%$busqueda%"]);
        $totalRegistros = $stmtTotal->fetchColumn();
        
        $stmt = $db->prepare("SELECT * FROM productos WHERE nombre LIKE :q ORDER BY nombre ASC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':q', "%$busqueda%", PDO::PARAM_STR);
        $stmt->bindValue(':limit', $porPagina, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
    } else {
        $totalRegistros = $db->query("SELECT COUNT(*) FROM productos")->fetchColumn();
        
        $stmt = $db->prepare("SELECT * FROM productos ORDER BY nombre ASC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', $porPagina, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
    }
    
    $registros = $stmt->fetchAll();
    $totalPaginas = ceil($totalRegistros / $porPagina);
    
} catch (PDOException $e) {
    die("Error al consultar: " . $e->getMessage());
}

$mensaje = '';
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'creado') $mensaje = 'Producto creado correctamente.';
    if ($_GET['msg'] === 'editado') $mensaje = 'Producto actualizado correctamente.';
    if ($_GET['msg'] === 'eliminado') $mensaje = 'Producto eliminado correctamente.';
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Productos</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <span>Productos</span>
            </div>
        </div>
        <a href="crear.php" class="btn btn-primary-dash">➕ Nuevo Producto</a>
    </div>

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-success">✅ <?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['error']) && $_GET['error'] === 'integridad'): ?>
        <div class="alert alert-warning">⚠️ No se puede eliminar el producto porque tiene órdenes de producción asociadas.</div>
    <?php endif; ?>

    <div class="table-container">
        <div class="table-header">
            <h3 class="table-title">Lista de Productos (<?php echo $totalRegistros; ?>)</h3>
            <form method="GET" action="listar.php" class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" name="q" placeholder="Buscar producto..." value="<?php echo htmlspecialchars($busqueda); ?>">
                <?php if (!empty($busqueda)): ?>
                    <a href="listar.php" style="color:#888; text-decoration:none; font-size:12px;">✖</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if (empty($registros)): ?>
            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <p>No se encontraron productos.</p>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Unidad</th>
                        <th>Costo Est.</th>
                        <th>Precio Venta</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registros as $row): ?>
                        <tr>
                            <td class="data-mono"><?php echo $row['id_producto']; ?></td>
                            <td style="font-weight:var(--semibold);"><?php echo htmlspecialchars($row['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($row['unidad']); ?></td>
                            <td class="data-mono">$<?php echo number_format($row['costo_estandar'], 2); ?></td>
                            <td class="data-mono">$<?php echo number_format($row['precio_venta'], 2); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $row['activo'] ? 'activo' : 'inactivo'; ?>">
                                    <?php echo $row['activo'] ? 'Activo' : 'Inactivo'; ?>
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="editar.php?id=<?php echo $row['id_producto']; ?>" class="btn btn-sm btn-outline">✏️ Editar</a>
                                    <a href="eliminar.php?id=<?php echo $row['id_producto']; ?>" class="btn btn-sm btn-danger">🗑️</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php if ($totalPaginas > 1): ?>
                <div class="pagination">
                    <?php if ($pagina > 1): ?>
                        <a href="?q=<?php echo urlencode($busqueda); ?>&p=<?php echo $pagina - 1; ?>">&laquo;</a>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                        <a href="?q=<?php echo urlencode($busqueda); ?>&p=<?php echo $i; ?>" class="<?php echo $i === $pagina ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    <?php if ($pagina < $totalPaginas): ?>
                        <a href="?q=<?php echo urlencode($busqueda); ?>&p=<?php echo $pagina + 1; ?>">&raquo;</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
