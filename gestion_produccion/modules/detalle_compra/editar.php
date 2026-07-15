<?php
/**
 * modules/detalle_compra/editar.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Editar Detalle de Compra';
$paginaActual = 'detalle_compra';
$error = '';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: listar.php');
    exit;
}

try {
    $stmt = $db->prepare("SELECT * FROM detalle_compra WHERE id_detalle_compra = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $registro = $stmt->fetch();
    
    if (!$registro) {
        header('Location: listar.php');
        exit;
    }
    
    $ordenes = $db->query("SELECT id_compra FROM ordenes_compra WHERE estado != 'cancelado' ORDER BY id_compra DESC")->fetchAll();
    $materiales = $db->query("SELECT id_material, nombre, unidad FROM materiales ORDER BY nombre")->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_compra = (int)($_POST['id_compra'] ?? 0);
    $id_material = (int)($_POST['id_material'] ?? 0);
    $cantidad_nueva = (float)($_POST['cantidad'] ?? 0);
    $precio_unitario_nuevo = (float)($_POST['precio_unitario'] ?? 0);
    
    $subtotal_nuevo = $cantidad_nueva * $precio_unitario_nuevo;
    $diferencia_cantidad = $cantidad_nueva - $registro['cantidad'];
    $diferencia_subtotal = $subtotal_nuevo - $registro['subtotal'];
    
    if (empty($id_compra) || empty($id_material) || $cantidad_nueva <= 0) {
        $error = 'Orden, Material y Cantidad (>0) son obligatorios.';
    } else {
        try {
            $db->beginTransaction();
            
            // 1. Si cambió el material (complejo), revertir el viejo y aplicar el nuevo
            if ($id_material != $registro['id_material']) {
                // Revertir material viejo
                $stmtRev = $db->prepare("UPDATE materiales SET stock_actual = stock_actual - :cant WHERE id_material = :id_old");
                $stmtRev->bindValue(':cant', $registro['cantidad'], PDO::PARAM_STR);
                $stmtRev->bindValue(':id_old', $registro['id_material'], PDO::PARAM_INT);
                $stmtRev->execute();
                
                // Aplicar material nuevo
                $stmtApl = $db->prepare("UPDATE materiales SET stock_actual = stock_actual + :cant WHERE id_material = :id_new");
                $stmtApl->bindValue(':cant', $cantidad_nueva, PDO::PARAM_STR);
                $stmtApl->bindValue(':id_new', $id_material, PDO::PARAM_INT);
                $stmtApl->execute();
            } else {
                // Si es el mismo material, solo ajustar la diferencia de stock
                $stmtAjuste = $db->prepare("UPDATE materiales SET stock_actual = stock_actual + :dif WHERE id_material = :id");
                $stmtAjuste->bindValue(':dif', $diferencia_cantidad, PDO::PARAM_STR);
                $stmtAjuste->bindValue(':id', $id_material, PDO::PARAM_INT);
                $stmtAjuste->execute();
            }
            
            // 2. Ajustar total de la orden de compra si cambió de orden (complejo) o es la misma (simple)
            if ($id_compra != $registro['id_compra']) {
                // Restar a orden vieja
                $db->query("UPDATE ordenes_compra SET total = total - {$registro['subtotal']} WHERE id_compra = {$registro['id_compra']}");
                // Sumar a orden nueva
                $db->query("UPDATE ordenes_compra SET total = total + {$subtotal_nuevo} WHERE id_compra = {$id_compra}");
            } else {
                // Misma orden, ajustar diferencia
                $stmtAjusteOrd = $db->prepare("UPDATE ordenes_compra SET total = total + :dif WHERE id_compra = :id");
                $stmtAjusteOrd->bindValue(':dif', $diferencia_subtotal, PDO::PARAM_STR);
                $stmtAjusteOrd->bindValue(':id', $id_compra, PDO::PARAM_INT);
                $stmtAjusteOrd->execute();
            }
            
            // 3. Actualizar el registro del detalle
            $stmtUpdate = $db->prepare("UPDATE detalle_compra SET id_compra = :compra, id_material = :mat, cantidad = :cant, precio_unitario = :precio, subtotal = :sub WHERE id_detalle_compra = :id");
            $stmtUpdate->bindValue(':compra', $id_compra, PDO::PARAM_INT);
            $stmtUpdate->bindValue(':mat', $id_material, PDO::PARAM_INT);
            $stmtUpdate->bindValue(':cant', $cantidad_nueva, PDO::PARAM_STR);
            $stmtUpdate->bindValue(':precio', $precio_unitario_nuevo, PDO::PARAM_STR);
            $stmtUpdate->bindValue(':sub', $subtotal_nuevo, PDO::PARAM_STR);
            $stmtUpdate->bindValue(':id', $id, PDO::PARAM_INT);
            $stmtUpdate->execute();
            
            $db->commit();
            header('Location: listar.php?msg=editado');
            exit;
        } catch (PDOException $e) {
            $db->rollBack();
            $error = 'Error al actualizar detalle: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Editar Detalle de Compra #<?php echo $id; ?></h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Detalles de Compra</a> / 
                <span>Editar</span>
            </div>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="editar.php?id=<?php echo $id; ?>">
            <div class="form-row">
                <div class="form-group">
                    <label for="id_compra">Orden de Compra *</label>
                    <?php $ordSel = $_POST['id_compra'] ?? $registro['id_compra']; ?>
                    <select id="id_compra" name="id_compra" required>
                        <option value="">Seleccione una orden...</option>
                        <?php foreach ($ordenes as $o): ?>
                            <option value="<?php echo $o['id_compra']; ?>" <?php echo ($ordSel == $o['id_compra']) ? 'selected' : ''; ?>>
                                Orden #<?php echo $o['id_compra']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="id_material">Material Comprado *</label>
                    <?php $matSel = $_POST['id_material'] ?? $registro['id_material']; ?>
                    <select id="id_material" name="id_material" required>
                        <option value="">Seleccione un material...</option>
                        <?php foreach ($materiales as $m): ?>
                            <option value="<?php echo $m['id_material']; ?>" <?php echo ($matSel == $m['id_material']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($m['nombre']) . ' (' . $m['unidad'] . ')'; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="cantidad">Cantidad Recibida *</label>
                    <input type="number" step="0.01" id="cantidad" name="cantidad" value="<?php echo htmlspecialchars($_POST['cantidad'] ?? $registro['cantidad']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="precio_unitario">Precio Unitario *</label>
                    <input type="number" step="0.01" id="precio_unitario" name="precio_unitario" value="<?php echo htmlspecialchars($_POST['precio_unitario'] ?? $registro['precio_unitario']); ?>" required>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary-dash">💾 Guardar Cambios</button>
                <a href="listar.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
