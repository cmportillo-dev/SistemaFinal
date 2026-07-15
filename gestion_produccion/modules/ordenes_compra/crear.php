<?php
/**
 * modules/ordenes_compra/crear.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Nueva Orden de Compra';
$paginaActual = 'ordenes_compra';
$error = '';
$db = getDB();

try {
    $proveedores = $db->query("SELECT id_proveedor, nombre FROM proveedores ORDER BY nombre")->fetchAll();
} catch (PDOException $e) {
    die("Error al cargar datos: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_proveedor = (int)($_POST['id_proveedor'] ?? 0);
    $fecha = trim($_POST['fecha'] ?? '');
    $estado = trim($_POST['estado'] ?? '');
    $total = (float)($_POST['total'] ?? 0);
    
    if (empty($id_proveedor) || empty($fecha) || empty($estado)) {
        $error = 'Proveedor, fecha y estado son campos obligatorios.';
    } else {
        try {
            $stmt = $db->prepare("INSERT INTO ordenes_compra (id_proveedor, fecha, estado, total) VALUES (:prov, :fecha, :est, :tot)");
            $stmt->bindValue(':prov', $id_proveedor, PDO::PARAM_INT);
            $stmt->bindValue(':fecha', $fecha, PDO::PARAM_STR);
            $stmt->bindValue(':est', $estado, PDO::PARAM_STR);
            $stmt->bindValue(':tot', $total, PDO::PARAM_STR);
            $stmt->execute();
            
            header('Location: listar.php?msg=creado');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al crear la orden: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Nueva Orden de Compra</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Órdenes de Compra</a> / 
                <span>Nueva</span>
            </div>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="crear.php">
            <div class="form-group">
                <label for="id_proveedor">Proveedor *</label>
                <select id="id_proveedor" name="id_proveedor" required>
                    <option value="">Seleccione un proveedor...</option>
                    <?php foreach ($proveedores as $p): ?>
                        <option value="<?php echo $p['id_proveedor']; ?>" <?php echo (($_POST['id_proveedor'] ?? '') == $p['id_proveedor']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($p['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="fecha">Fecha *</label>
                    <input type="date" id="fecha" name="fecha" value="<?php echo htmlspecialchars($_POST['fecha'] ?? date('Y-m-d')); ?>" required>
                </div>
                <div class="form-group">
                    <label for="estado">Estado *</label>
                    <select id="estado" name="estado" required>
                        <option value="pendiente" <?php echo (($_POST['estado'] ?? '') === 'pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                        <option value="recibido" <?php echo (($_POST['estado'] ?? '') === 'recibido') ? 'selected' : ''; ?>>Recibido</option>
                        <option value="cancelado" <?php echo (($_POST['estado'] ?? '') === 'cancelado') ? 'selected' : ''; ?>>Cancelado</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="total">Monto Total</label>
                <input type="number" step="0.01" id="total" name="total" value="<?php echo htmlspecialchars($_POST['total'] ?? '0'); ?>">
                <small style="color:#666;">Nota: En una implementación avanzada, el total se calcula a partir de los detalles de compra.</small>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary-dash">💾 Guardar Orden</button>
                <a href="listar.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
