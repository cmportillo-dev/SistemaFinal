<?php
/**
 * modules/productos/editar.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Editar Producto';
$paginaActual = 'productos';
$error = '';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: listar.php');
    exit;
}

try {
    $stmt = $db->prepare("SELECT * FROM productos WHERE id_producto = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $registro = $stmt->fetch();
    
    if (!$registro) {
        header('Location: listar.php');
        exit;
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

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
            $stmt = $db->prepare("UPDATE productos SET nombre = :nombre, descripcion = :descripcion, unidad = :unidad, costo_estandar = :costo, precio_venta = :precio, activo = :activo WHERE id_producto = :id");
            $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $descripcion, PDO::PARAM_STR);
            $stmt->bindValue(':unidad', $unidad, PDO::PARAM_STR);
            $stmt->bindValue(':costo', $costo, PDO::PARAM_STR);
            $stmt->bindValue(':precio', $precio, PDO::PARAM_STR);
            $stmt->bindValue(':activo', $activo, PDO::PARAM_INT);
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
            <h1 class="content-title">Editar Producto</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Productos</a> / 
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
                <label for="nombre">Nombre del Producto *</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($_POST['nombre'] ?? $registro['nombre']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion"><?php echo htmlspecialchars($_POST['descripcion'] ?? $registro['descripcion']); ?></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="unidad">Unidad de Medida *</label>
                    <input type="text" id="unidad" name="unidad" value="<?php echo htmlspecialchars($_POST['unidad'] ?? $registro['unidad']); ?>" required>
                </div>
                <div class="form-group" style="display:flex; align-items:center; gap:0.5rem; margin-top:1.5rem;">
                    <?php $chk = isset($_POST['nombre']) ? isset($_POST['activo']) : $registro['activo']; ?>
                    <input type="checkbox" id="activo" name="activo" value="1" <?php echo $chk ? 'checked' : ''; ?> style="width:auto;">
                    <label for="activo" style="margin:0;">Producto Activo</label>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="costo_estandar">Costo Estándar</label>
                    <input type="number" step="0.01" id="costo_estandar" name="costo_estandar" value="<?php echo htmlspecialchars($_POST['costo_estandar'] ?? $registro['costo_estandar']); ?>">
                </div>
                <div class="form-group">
                    <label for="precio_venta">Precio de Venta</label>
                    <input type="number" step="0.01" id="precio_venta" name="precio_venta" value="<?php echo htmlspecialchars($_POST['precio_venta'] ?? $registro['precio_venta']); ?>">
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
