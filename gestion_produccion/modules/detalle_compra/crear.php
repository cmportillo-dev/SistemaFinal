<?php
/**
 * modules/detalle_compra/crear.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Agregar Detalle a Compra';
$paginaActual = 'detalle_compra';
$error = '';
$db = getDB();

try {
    $ordenes = $db->query("SELECT id_compra FROM ordenes_compra WHERE estado != 'cancelado' ORDER BY id_compra DESC")->fetchAll();
    $materiales = $db->query("SELECT id_material, nombre, unidad, costo_unitario FROM materiales ORDER BY nombre")->fetchAll();
} catch (PDOException $e) {
    die("Error al cargar datos: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_compra = (int)($_POST['id_compra'] ?? 0);
    $id_material = (int)($_POST['id_material'] ?? 0);
    $cantidad = (float)($_POST['cantidad'] ?? 0);
    $precio_unitario = (float)($_POST['precio_unitario'] ?? 0);
    
    $subtotal = $cantidad * $precio_unitario;
    
    if (empty($id_compra) || empty($id_material) || $cantidad <= 0) {
        $error = 'Orden, Material y Cantidad (>0) son obligatorios.';
    } else {
        try {
            $db->beginTransaction();
            
            // 1. Insertar detalle
            $stmt = $db->prepare("INSERT INTO detalle_compra (id_compra, id_material, cantidad, precio_unitario, subtotal) VALUES (:compra, :mat, :cant, :precio, :sub)");
            $stmt->bindValue(':compra', $id_compra, PDO::PARAM_INT);
            $stmt->bindValue(':mat', $id_material, PDO::PARAM_INT);
            $stmt->bindValue(':cant', $cantidad, PDO::PARAM_STR);
            $stmt->bindValue(':precio', $precio_unitario, PDO::PARAM_STR);
            $stmt->bindValue(':sub', $subtotal, PDO::PARAM_STR);
            $stmt->execute();
            
            // 2. Sumar stock al material (porque lo estamos comprando y recibiendo)
            $stmtStock = $db->prepare("UPDATE materiales SET stock_actual = stock_actual + :cant WHERE id_material = :id");
            $stmtStock->bindValue(':cant', $cantidad, PDO::PARAM_STR);
            $stmtStock->bindValue(':id', $id_material, PDO::PARAM_INT);
            $stmtStock->execute();
            
            // 3. (Opcional) Sumar al total de la orden de compra
            $stmtTotal = $db->prepare("UPDATE ordenes_compra SET total = total + :sub WHERE id_compra = :id");
            $stmtTotal->bindValue(':sub', $subtotal, PDO::PARAM_STR);
            $stmtTotal->bindValue(':id', $id_compra, PDO::PARAM_INT);
            $stmtTotal->execute();
            
            $db->commit();
            header('Location: listar.php?msg=creado');
            exit;
        } catch (PDOException $e) {
            $db->rollBack();
            $error = 'Error al registrar detalle: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Agregar Material a Orden de Compra</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Detalles de Compra</a> / 
                <span>Nuevo</span>
            </div>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="crear.php">
            <div class="form-row">
                <div class="form-group">
                    <label for="id_compra">Orden de Compra *</label>
                    <select id="id_compra" name="id_compra" required>
                        <option value="">Seleccione una orden...</option>
                        <?php foreach ($ordenes as $o): ?>
                            <option value="<?php echo $o['id_compra']; ?>" <?php echo (($_POST['id_compra'] ?? '') == $o['id_compra']) ? 'selected' : ''; ?>>
                                Orden #<?php echo $o['id_compra']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="id_material">Material Comprado *</label>
                    <select id="id_material" name="id_material" required onchange="setPrecio()">
                        <option value="">Seleccione un material...</option>
                        <?php foreach ($materiales as $m): ?>
                            <option value="<?php echo $m['id_material']; ?>" data-precio="<?php echo $m['costo_unitario']; ?>" <?php echo (($_POST['id_material'] ?? '') == $m['id_material']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($m['nombre']) . ' (' . $m['unidad'] . ')'; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="cantidad">Cantidad Recibida *</label>
                    <input type="number" step="0.01" id="cantidad" name="cantidad" value="<?php echo htmlspecialchars($_POST['cantidad'] ?? '0'); ?>" required>
                </div>
                <div class="form-group">
                    <label for="precio_unitario">Precio Unitario *</label>
                    <input type="number" step="0.01" id="precio_unitario" name="precio_unitario" value="<?php echo htmlspecialchars($_POST['precio_unitario'] ?? '0'); ?>" required>
                </div>
            </div>
            
            <div class="alert alert-info" style="margin-bottom:var(--spacing-md);">
                ℹ️ El subtotal de la línea se calculará automáticamente y se agregará al Total de la Orden de Compra. El stock del material aumentará.
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary-dash">💾 Guardar Detalle</button>
                <a href="listar.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<script>
function setPrecio() {
    const select = document.getElementById('id_material');
    const option = select.options[select.selectedIndex];
    const precio = option.getAttribute('data-precio');
    if (precio) {
        document.getElementById('precio_unitario').value = precio;
    }
}
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
