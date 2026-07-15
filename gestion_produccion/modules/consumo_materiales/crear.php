<?php
/**
 * modules/consumo_materiales/crear.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Registrar Consumo';
$paginaActual = 'consumo_materiales';
$error = '';
$db = getDB();

try {
    $ordenes = $db->query("SELECT id_orden FROM ordenes_produccion WHERE estado IN ('pendiente', 'en_proceso') ORDER BY id_orden DESC")->fetchAll();
    $materiales = $db->query("SELECT id_material, nombre, unidad, stock_actual FROM materiales ORDER BY nombre")->fetchAll();
} catch (PDOException $e) {
    die("Error al cargar datos: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_orden = (int)($_POST['id_orden'] ?? 0);
    $id_material = (int)($_POST['id_material'] ?? 0);
    $cantidad_usada = $_POST['cantidad_usada'] ?? 0;
    
    if (empty($id_orden) || empty($id_material) || $cantidad_usada <= 0) {
        $error = 'Todos los campos son obligatorios y la cantidad debe ser mayor a 0.';
    } else {
        try {
            $db->beginTransaction();
            
            // 1. Insertar consumo
            $stmt = $db->prepare("INSERT INTO consumo_materiales (id_orden, id_material, cantidad_usada) VALUES (:ord, :mat, :cant)");
            $stmt->bindValue(':ord', $id_orden, PDO::PARAM_INT);
            $stmt->bindValue(':mat', $id_material, PDO::PARAM_INT);
            $stmt->bindValue(':cant', $cantidad_usada, PDO::PARAM_STR);
            $stmt->execute();
            
            // 2. Restar stock del material
            $stmtStock = $db->prepare("UPDATE materiales SET stock_actual = stock_actual - :cant WHERE id_material = :id");
            $stmtStock->bindValue(':cant', $cantidad_usada, PDO::PARAM_STR);
            $stmtStock->bindValue(':id', $id_material, PDO::PARAM_INT);
            $stmtStock->execute();
            
            $db->commit();
            header('Location: listar.php?msg=creado');
            exit;
        } catch (PDOException $e) {
            $db->rollBack();
            $error = 'Error al registrar consumo: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Registrar Consumo de Material</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Consumos</a> / 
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
                    <label for="id_orden">Orden de Producción *</label>
                    <select id="id_orden" name="id_orden" required>
                        <option value="">Seleccione una orden...</option>
                        <?php foreach ($ordenes as $o): ?>
                            <option value="<?php echo $o['id_orden']; ?>" <?php echo (($_POST['id_orden'] ?? '') == $o['id_orden']) ? 'selected' : ''; ?>>
                                Orden #<?php echo $o['id_orden']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="id_material">Material Usado *</label>
                    <select id="id_material" name="id_material" required>
                        <option value="">Seleccione un material...</option>
                        <?php foreach ($materiales as $m): ?>
                            <option value="<?php echo $m['id_material']; ?>" <?php echo (($_POST['id_material'] ?? '') == $m['id_material']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($m['nombre']) . ' (Stock: ' . $m['stock_actual'] . ' ' . $m['unidad'] . ')'; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="cantidad_usada">Cantidad Usada *</label>
                <input type="number" step="0.01" id="cantidad_usada" name="cantidad_usada" value="<?php echo htmlspecialchars($_POST['cantidad_usada'] ?? '0'); ?>" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary-dash">💾 Guardar Consumo</button>
                <a href="listar.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
