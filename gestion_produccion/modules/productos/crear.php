<?php
/**
 * modules/productos/crear.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Nuevo Producto';
$paginaActual = 'productos';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $unidad = trim($_POST['unidad'] ?? '');
    $costo = $_POST['costo_estandar'] ?? 0;
    $precio = $_POST['precio_venta'] ?? 0;
    $activo = isset($_POST['activo']) ? 1 : 0;
    
    if (empty($nombre) || empty($unidad)) {
        $error = 'Nombre y unidad son campos obligatorios.';
    } else {
        try {
            $db = getDB();
            $stmt = $db->prepare("INSERT INTO productos (nombre, descripcion, unidad, costo_estandar, precio_venta, activo) VALUES (:nombre, :descripcion, :unidad, :costo, :precio, :activo)");
            $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $descripcion, PDO::PARAM_STR);
            $stmt->bindValue(':unidad', $unidad, PDO::PARAM_STR);
            $stmt->bindValue(':costo', $costo, PDO::PARAM_STR);
            $stmt->bindValue(':precio', $precio, PDO::PARAM_STR);
            $stmt->bindValue(':activo', $activo, PDO::PARAM_INT);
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
            <h1 class="content-title">Nuevo Producto</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Productos</a> / 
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
                <label for="nombre">Nombre del Producto *</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion"><?php echo htmlspecialchars($_POST['descripcion'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="unidad">Unidad de Medida *</label>
                    <input type="text" id="unidad" name="unidad" placeholder="Ej: Unidad, Kg, Litro" value="<?php echo htmlspecialchars($_POST['unidad'] ?? ''); ?>" required>
                </div>
                <div class="form-group" style="display:flex; align-items:center; gap:0.5rem; margin-top:1.5rem;">
                    <input type="checkbox" id="activo" name="activo" value="1" <?php echo (!isset($_POST['nombre']) || isset($_POST['activo'])) ? 'checked' : ''; ?> style="width:auto;">
                    <label for="activo" style="margin:0;">Producto Activo</label>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="costo_estandar">Costo Estándar</label>
                    <input type="number" step="0.01" id="costo_estandar" name="costo_estandar" value="<?php echo htmlspecialchars($_POST['costo_estandar'] ?? '0'); ?>">
                </div>
                <div class="form-group">
                    <label for="precio_venta">Precio de Venta</label>
                    <input type="number" step="0.01" id="precio_venta" name="precio_venta" value="<?php echo htmlspecialchars($_POST['precio_venta'] ?? '0'); ?>">
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary-dash">💾 Guardar Producto</button>
                <a href="listar.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
