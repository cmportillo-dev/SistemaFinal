<?php
/**
 * modules/detalle_produccion/crear.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Nuevo Detalle de Producción';
$paginaActual = 'detalle_produccion';
$error = '';
$db = getDB();

// Obtener órdenes activas y máquinas
try {
    $ordenes = $db->query("SELECT id_orden FROM ordenes_produccion WHERE estado IN ('pendiente', 'en_proceso') ORDER BY id_orden DESC")->fetchAll();
    $maquinas = $db->query("SELECT id_maquina, nombre FROM maquinas WHERE estado = 'activa' ORDER BY nombre")->fetchAll();
} catch (PDOException $e) {
    die("Error al cargar datos: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_orden = (int)($_POST['id_orden'] ?? 0);
    $id_maquina = (int)($_POST['id_maquina'] ?? 0);
    $tiempo_trabajo = $_POST['tiempo_trabajo'] ?? 0;
    $cantidad_producida = (int)($_POST['cantidad_producida'] ?? 0);
    
    if (empty($id_orden) || empty($id_maquina)) {
        $error = 'Orden y Máquina son campos obligatorios.';
    } else {
        try {
            $stmt = $db->prepare("INSERT INTO detalle_produccion (id_orden, id_maquina, tiempo_trabajo, cantidad_producida) VALUES (:ord, :maq, :tiempo, :cant)");
            $stmt->bindValue(':ord', $id_orden, PDO::PARAM_INT);
            $stmt->bindValue(':maq', $id_maquina, PDO::PARAM_INT);
            $stmt->bindValue(':tiempo', $tiempo_trabajo, PDO::PARAM_STR);
            $stmt->bindValue(':cant', $cantidad_producida, PDO::PARAM_INT);
            $stmt->execute();
            
            header('Location: listar.php?msg=creado');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al crear el detalle: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Nuevo Detalle de Producción</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Detalles</a> / 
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
                    <label for="id_maquina">Máquina Usada *</label>
                    <select id="id_maquina" name="id_maquina" required>
                        <option value="">Seleccione una máquina...</option>
                        <?php foreach ($maquinas as $m): ?>
                            <option value="<?php echo $m['id_maquina']; ?>" <?php echo (($_POST['id_maquina'] ?? '') == $m['id_maquina']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($m['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="tiempo_trabajo">Tiempo de Trabajo (Horas)</label>
                    <input type="number" step="0.1" id="tiempo_trabajo" name="tiempo_trabajo" value="<?php echo htmlspecialchars($_POST['tiempo_trabajo'] ?? '0'); ?>">
                </div>
                <div class="form-group">
                    <label for="cantidad_producida">Cantidad Producida</label>
                    <input type="number" id="cantidad_producida" name="cantidad_producida" value="<?php echo htmlspecialchars($_POST['cantidad_producida'] ?? '0'); ?>">
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary-dash">💾 Guardar Detalle</button>
                <a href="listar.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
