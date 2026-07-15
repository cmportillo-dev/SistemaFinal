<?php
/**
 * modules/ordenes_compra/editar.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Editar Orden de Compra';
$paginaActual = 'ordenes_compra';
$error = '';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: listar.php');
    exit;
}

try {
    $stmt = $db->prepare("SELECT * FROM ordenes_compra WHERE id_compra = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $registro = $stmt->fetch();
    
    if (!$registro) {
        header('Location: listar.php');
        exit;
    }
    
    $proveedores = $db->query("SELECT id_proveedor, nombre FROM proveedores ORDER BY nombre")->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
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
            $stmt = $db->prepare("UPDATE ordenes_compra SET id_proveedor = :prov, fecha = :fecha, estado = :est, total = :tot WHERE id_compra = :id");
            $stmt->bindValue(':prov', $id_proveedor, PDO::PARAM_INT);
            $stmt->bindValue(':fecha', $fecha, PDO::PARAM_STR);
            $stmt->bindValue(':est', $estado, PDO::PARAM_STR);
            $stmt->bindValue(':tot', $total, PDO::PARAM_STR);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            header('Location: listar.php?msg=editado');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al actualizar: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Editar Orden de Compra #<?php echo $id; ?></h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Órdenes de Compra</a> / 
                <span>Editar</span>
            </div>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="editar.php?id=<?php echo $id; ?>">
            <div class="form-group">
                <label for="id_proveedor">Proveedor *</label>
                <?php $provSel = $_POST['id_proveedor'] ?? $registro['id_proveedor']; ?>
                <select id="id_proveedor" name="id_proveedor" required>
                    <option value="">Seleccione un proveedor...</option>
                    <?php foreach ($proveedores as $p): ?>
                        <option value="<?php echo $p['id_proveedor']; ?>" <?php echo ($provSel == $p['id_proveedor']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($p['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="fecha">Fecha *</label>
                    <input type="date" id="fecha" name="fecha" value="<?php echo htmlspecialchars($_POST['fecha'] ?? $registro['fecha']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="estado">Estado *</label>
                    <?php $estSel = $_POST['estado'] ?? $registro['estado']; ?>
                    <select id="estado" name="estado" required>
                        <option value="pendiente" <?php echo ($estSel === 'pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                        <option value="recibido" <?php echo ($estSel === 'recibido') ? 'selected' : ''; ?>>Recibido</option>
                        <option value="cancelado" <?php echo ($estSel === 'cancelado') ? 'selected' : ''; ?>>Cancelado</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="total">Monto Total</label>
                <input type="number" step="0.01" id="total" name="total" value="<?php echo htmlspecialchars($_POST['total'] ?? $registro['total']); ?>">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary-dash">💾 Guardar Cambios</button>
                <a href="listar.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
