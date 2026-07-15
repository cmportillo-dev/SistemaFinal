<?php
/**
 * modules/consumo_materiales/editar.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Editar Consumo';
$paginaActual = 'consumo_materiales';
$error = '';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: listar.php');
    exit;
}

try {
    $stmt = $db->prepare("SELECT * FROM consumo_materiales WHERE id_consumo = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $registro = $stmt->fetch();
    
    if (!$registro) {
        header('Location: listar.php');
        exit;
    }
    
    $ordenes = $db->query("SELECT id_orden FROM ordenes_produccion ORDER BY id_orden DESC")->fetchAll();
    $materiales = $db->query("SELECT id_material, nombre, unidad, stock_actual FROM materiales ORDER BY nombre")->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_orden = (int)($_POST['id_orden'] ?? 0);
    $id_material = (int)($_POST['id_material'] ?? 0);
    $cantidad_usada_nueva = $_POST['cantidad_usada'] ?? 0;
    
    if (empty($id_orden) || empty($id_material) || $cantidad_usada_nueva <= 0) {
        $error = 'Todos los campos son obligatorios y la cantidad debe ser mayor a 0.';
    } else {
        try {
            $db->beginTransaction();
            
            // 1. Restaurar el stock del material ORIGINAL
            $stmtRestaurar = $db->prepare("UPDATE materiales SET stock_actual = stock_actual + :cant WHERE id_material = :id");
            $stmtRestaurar->bindValue(':cant', $registro['cantidad_usada'], PDO::PARAM_STR);
            $stmtRestaurar->bindValue(':id', $registro['id_material'], PDO::PARAM_INT);
            $stmtRestaurar->execute();
            
            // 2. Restar el stock del material NUEVO
            $stmtRestar = $db->prepare("UPDATE materiales SET stock_actual = stock_actual - :cant WHERE id_material = :id");
            $stmtRestar->bindValue(':cant', $cantidad_usada_nueva, PDO::PARAM_STR);
            $stmtRestar->bindValue(':id', $id_material, PDO::PARAM_INT);
            $stmtRestar->execute();
            
            // 3. Actualizar el consumo
            $stmtUpdate = $db->prepare("UPDATE consumo_materiales SET id_orden = :ord, id_material = :mat, cantidad_usada = :cant WHERE id_consumo = :id");
            $stmtUpdate->bindValue(':ord', $id_orden, PDO::PARAM_INT);
            $stmtUpdate->bindValue(':mat', $id_material, PDO::PARAM_INT);
            $stmtUpdate->bindValue(':cant', $cantidad_usada_nueva, PDO::PARAM_STR);
            $stmtUpdate->bindValue(':id', $id, PDO::PARAM_INT);
            $stmtUpdate->execute();
            
            $db->commit();
            header('Location: listar.php?msg=editado');
            exit;
        } catch (PDOException $e) {
            $db->rollBack();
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
            <h1 class="content-title">Editar Consumo #<?php echo $id; ?></h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Consumos</a> / 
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
                    <label for="id_orden">Orden de Producción *</label>
                    <?php $ordSel = $_POST['id_orden'] ?? $registro['id_orden']; ?>
                    <select id="id_orden" name="id_orden" required>
                        <option value="">Seleccione una orden...</option>
                        <?php foreach ($ordenes as $o): ?>
                            <option value="<?php echo $o['id_orden']; ?>" <?php echo ($ordSel == $o['id_orden']) ? 'selected' : ''; ?>>
                                Orden #<?php echo $o['id_orden']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="id_material">Material Usado *</label>
                    <?php $matSel = $_POST['id_material'] ?? $registro['id_material']; ?>
                    <select id="id_material" name="id_material" required>
                        <option value="">Seleccione un material...</option>
                        <?php foreach ($materiales as $m): ?>
                            <option value="<?php echo $m['id_material']; ?>" <?php echo ($matSel == $m['id_material']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($m['nombre']) . ' (Stock: ' . $m['stock_actual'] . ' ' . $m['unidad'] . ')'; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="cantidad_usada">Cantidad Usada *</label>
                <input type="number" step="0.01" id="cantidad_usada" name="cantidad_usada" value="<?php echo htmlspecialchars($_POST['cantidad_usada'] ?? $registro['cantidad_usada']); ?>" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary-dash">💾 Guardar Cambios</button>
                <a href="listar.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
