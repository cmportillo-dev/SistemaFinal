<?php
/**
 * modules/costos/crear.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Registrar Costo';
$paginaActual = 'costos';
$error = '';
$db = getDB();

try {
    $ordenes = $db->query("SELECT id_orden FROM ordenes_produccion ORDER BY id_orden DESC")->fetchAll();
} catch (PDOException $e) {
    die("Error al cargar datos: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_orden = (int)($_POST['id_orden'] ?? 0);
    $mano_obra = (float)($_POST['mano_obra'] ?? 0);
    $costo_materiales = (float)($_POST['costo_materiales'] ?? 0);
    $costos_indirectos = (float)($_POST['costos_indirectos'] ?? 0);
    
    // Cálculo automático
    $costo_total = $mano_obra + $costo_materiales + $costos_indirectos;
    
    if (empty($id_orden)) {
        $error = 'La orden es obligatoria.';
    } else {
        try {
            $stmt = $db->prepare("INSERT INTO costos (id_orden, mano_obra, costo_materiales, costos_indirectos, costo_total) VALUES (:ord, :mo, :mat, :ind, :tot)");
            $stmt->bindValue(':ord', $id_orden, PDO::PARAM_INT);
            $stmt->bindValue(':mo', $mano_obra, PDO::PARAM_STR);
            $stmt->bindValue(':mat', $costo_materiales, PDO::PARAM_STR);
            $stmt->bindValue(':ind', $costos_indirectos, PDO::PARAM_STR);
            $stmt->bindValue(':tot', $costo_total, PDO::PARAM_STR);
            $stmt->execute();
            
            header('Location: listar.php?msg=creado');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al registrar: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Registrar Costo de Producción</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Costos</a> / 
                <span>Nuevo</span>
            </div>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="crear.php">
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
            
            <div class="form-row">
                <div class="form-group">
                    <label for="mano_obra">Costo Mano de Obra</label>
                    <input type="number" step="0.01" id="mano_obra" name="mano_obra" value="<?php echo htmlspecialchars($_POST['mano_obra'] ?? '0'); ?>">
                </div>
                <div class="form-group">
                    <label for="costo_materiales">Costo Materiales</label>
                    <input type="number" step="0.01" id="costo_materiales" name="costo_materiales" value="<?php echo htmlspecialchars($_POST['costo_materiales'] ?? '0'); ?>">
                </div>
                <div class="form-group">
                    <label for="costos_indirectos">Costos Indirectos</label>
                    <input type="number" step="0.01" id="costos_indirectos" name="costos_indirectos" value="<?php echo htmlspecialchars($_POST['costos_indirectos'] ?? '0'); ?>">
                </div>
            </div>
            
            <div class="alert alert-info" style="margin-bottom:var(--spacing-md);">
                ℹ️ El costo total se calculará automáticamente al guardar la información.
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary-dash">💾 Guardar Costos</button>
                <a href="listar.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
