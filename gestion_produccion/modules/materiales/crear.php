<?php
/**
 * modules/materiales/crear.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Nuevo Material';
$paginaActual = 'materiales';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $tipo = trim($_POST['tipo'] ?? '');
    $unidad = trim($_POST['unidad'] ?? '');
    $costo = $_POST['costo_unitario'] ?? 0;
    $stock_actual = $_POST['stock_actual'] ?? 0;
    $stock_minimo = $_POST['stock_minimo'] ?? 0;
    
    if (empty($nombre) || empty($unidad)) {
        $error = 'Nombre y unidad son campos obligatorios.';
    } else {
        try {
            $db = getDB();
            $stmt = $db->prepare("INSERT INTO materiales (nombre, tipo, unidad, costo_unitario, stock_actual, stock_minimo) VALUES (:nombre, :tipo, :unidad, :costo, :stock_actual, :stock_minimo)");
            $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindValue(':tipo', $tipo, PDO::PARAM_STR);
            $stmt->bindValue(':unidad', $unidad, PDO::PARAM_STR);
            $stmt->bindValue(':costo', $costo, PDO::PARAM_STR);
            $stmt->bindValue(':stock_actual', $stock_actual, PDO::PARAM_STR);
            $stmt->bindValue(':stock_minimo', $stock_minimo, PDO::PARAM_STR);
            $stmt->execute();
            
            header('Location: listar.php?msg=creado');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al crear: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Nuevo Material</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Materiales</a> / 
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
                <label for="nombre">Nombre del Material *</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>" required autofocus>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="tipo">Tipo / Categoría</label>
                    <input type="text" id="tipo" name="tipo" placeholder="Ej: Acero, Aluminio, Tornillos" value="<?php echo htmlspecialchars($_POST['tipo'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="unidad">Unidad de Medida *</label>
                    <input type="text" id="unidad" name="unidad" placeholder="Ej: Kg, Metro, Unidad" value="<?php echo htmlspecialchars($_POST['unidad'] ?? ''); ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="costo_unitario">Costo Unitario</label>
                <input type="number" step="0.01" id="costo_unitario" name="costo_unitario" value="<?php echo htmlspecialchars($_POST['costo_unitario'] ?? '0'); ?>">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="stock_actual">Stock Inicial</label>
                    <input type="number" step="0.01" id="stock_actual" name="stock_actual" value="<?php echo htmlspecialchars($_POST['stock_actual'] ?? '0'); ?>">
                </div>
                <div class="form-group">
                    <label for="stock_minimo">Stock Mínimo (Alerta)</label>
                    <input type="number" step="0.01" id="stock_minimo" name="stock_minimo" value="<?php echo htmlspecialchars($_POST['stock_minimo'] ?? '0'); ?>">
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary-dash">💾 Guardar Material</button>
                <a href="listar.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
