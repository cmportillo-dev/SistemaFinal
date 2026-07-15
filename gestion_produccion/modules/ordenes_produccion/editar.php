<?php
/**
 * modules/ordenes_produccion/editar.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Editar Orden de Producción';
$paginaActual = 'ordenes_produccion';
$error = '';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: listar.php');
    exit;
}

try {
    $stmt = $db->prepare("SELECT * FROM ordenes_produccion WHERE id_orden = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $registro = $stmt->fetch();
    
    if (!$registro) {
        header('Location: listar.php');
        exit;
    }
    
    $productos = $db->query("SELECT id_producto, nombre FROM productos ORDER BY nombre")->fetchAll();
    $empleados = $db->query("SELECT id_empleado, nombre FROM empleados ORDER BY nombre")->fetchAll();
    $clientes  = $db->query("SELECT id_cliente, nombre FROM clientes ORDER BY nombre")->fetchAll();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_producto = (int)($_POST['id_producto'] ?? 0);
    $id_empleado = (int)($_POST['id_empleado'] ?? 0);
    $id_cliente  = (int)($_POST['id_cliente'] ?? 0);
    $fecha       = trim($_POST['fecha'] ?? '');
    $estado      = trim($_POST['estado'] ?? '');
    
    if (empty($id_producto) || empty($id_empleado) || empty($id_cliente) || empty($fecha) || empty($estado)) {
        $error = 'Todos los campos son obligatorios.';
    } else {
        try {
            $stmt = $db->prepare("UPDATE ordenes_produccion SET id_producto = :prod, id_empleado = :emp, id_cliente = :cli, fecha = :fecha, estado = :est WHERE id_orden = :id");
            $stmt->bindValue(':prod', $id_producto, PDO::PARAM_INT);
            $stmt->bindValue(':emp', $id_empleado, PDO::PARAM_INT);
            $stmt->bindValue(':cli', $id_cliente, PDO::PARAM_INT);
            $stmt->bindValue(':fecha', $fecha, PDO::PARAM_STR);
            $stmt->bindValue(':est', $estado, PDO::PARAM_STR);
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
            <h1 class="content-title">Editar Orden de Producción #<?php echo $id; ?></h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Órdenes de Producción</a> / 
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
                    <label for="id_producto">Producto *</label>
                    <?php $prodSeleccionado = $_POST['id_producto'] ?? $registro['id_producto']; ?>
                    <select id="id_producto" name="id_producto" required>
                        <option value="">Seleccione un producto...</option>
                        <?php foreach ($productos as $p): ?>
                            <option value="<?php echo $p['id_producto']; ?>" <?php echo ($prodSeleccionado == $p['id_producto']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($p['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="id_cliente">Cliente *</label>
                    <?php $cliSeleccionado = $_POST['id_cliente'] ?? $registro['id_cliente']; ?>
                    <select id="id_cliente" name="id_cliente" required>
                        <option value="">Seleccione un cliente...</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?php echo $c['id_cliente']; ?>" <?php echo ($cliSeleccionado == $c['id_cliente']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="id_empleado">Empleado Asignado *</label>
                <?php $empSeleccionado = $_POST['id_empleado'] ?? $registro['id_empleado']; ?>
                <select id="id_empleado" name="id_empleado" required>
                    <option value="">Seleccione un empleado...</option>
                    <?php foreach ($empleados as $e): ?>
                        <option value="<?php echo $e['id_empleado']; ?>" <?php echo ($empSeleccionado == $e['id_empleado']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($e['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="fecha">Fecha *</label>
                    <input type="date" id="fecha" name="fecha" value="<?php echo htmlspecialchars($_POST['fecha'] ?? $registro['fecha']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="estado">Estado *</label>
                    <?php $estSeleccionado = $_POST['estado'] ?? $registro['estado']; ?>
                    <select id="estado" name="estado" required>
                        <option value="pendiente" <?php echo ($estSeleccionado === 'pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                        <option value="en_proceso" <?php echo ($estSeleccionado === 'en_proceso') ? 'selected' : ''; ?>>En Proceso</option>
                        <option value="terminado" <?php echo ($estSeleccionado === 'terminado') ? 'selected' : ''; ?>>Terminado</option>
                        <option value="cancelado" <?php echo ($estSeleccionado === 'cancelado') ? 'selected' : ''; ?>>Cancelado</option>
                    </select>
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
