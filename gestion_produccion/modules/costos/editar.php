<?php
/**
 * modules/costos/editar.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Editar Costo';
$paginaActual = 'costos';
$error = '';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: listar.php');
    exit;
}

try {
    $stmt = $db->prepare("SELECT * FROM costos WHERE id_costo = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $registro = $stmt->fetch();
    
    if (!$registro) {
        header('Location: listar.php');
        exit;
    }
    
    $ordenes = $db->query("SELECT id_orden FROM ordenes_produccion ORDER BY id_orden DESC")->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_orden = (int)($_POST['id_orden'] ?? 0);
    $mano_obra = (float)($_POST['mano_obra'] ?? 0);
    $costo_materiales = (float)($_POST['costo_materiales'] ?? 0);
    $costos_indirectos = (float)($_POST['costos_indirectos'] ?? 0);
    
    $costo_total = $mano_obra + $costo_materiales + $costos_indirectos;
    
    if (empty($id_orden)) {
        $error = 'La orden es obligatoria.';
    } else {
        try {
            $stmt = $db->prepare("UPDATE costos SET id_orden = :ord, mano_obra = :mo, costo_materiales = :mat, costos_indirectos = :ind, costo_total = :tot WHERE id_costo = :id");
            $stmt->bindValue(':ord', $id_orden, PDO::PARAM_INT);
            $stmt->bindValue(':mo', $mano_obra, PDO::PARAM_STR);
            $stmt->bindValue(':mat', $costo_materiales, PDO::PARAM_STR);
            $stmt->bindValue(':ind', $costos_indirectos, PDO::PARAM_STR);
            $stmt->bindValue(':tot', $costo_total, PDO::PARAM_STR);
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
            <h1 class="content-title">Editar Costo #<?php echo $id; ?></h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Costos</a> / 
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
            
            <div class="form-row">
                <div class="form-group">
                    <label for="mano_obra">Costo Mano de Obra</label>
                    <input type="number" step="0.01" id="mano_obra" name="mano_obra" value="<?php echo htmlspecialchars($_POST['mano_obra'] ?? $registro['mano_obra']); ?>">
                </div>
                <div class="form-group">
                    <label for="costo_materiales">Costo Materiales</label>
                    <input type="number" step="0.01" id="costo_materiales" name="costo_materiales" value="<?php echo htmlspecialchars($_POST['costo_materiales'] ?? $registro['costo_materiales']); ?>">
                </div>
                <div class="form-group">
                    <label for="costos_indirectos">Costos Indirectos</label>
                    <input type="number" step="0.01" id="costos_indirectos" name="costos_indirectos" value="<?php echo htmlspecialchars($_POST['costos_indirectos'] ?? $registro['costos_indirectos']); ?>">
                </div>
            </div>
            
            <div class="alert alert-info" style="margin-bottom:var(--spacing-md);">
                ℹ️ Costo Total Actual: $<?php echo number_format($registro['costo_total'], 2); ?>. Se recalculará automáticamente al guardar.
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary-dash">💾 Guardar Cambios</button>
                <a href="listar.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
