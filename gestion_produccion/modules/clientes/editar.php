<?php
/**
 * modules/clientes/editar.php
 * Formulario para editar un cliente existente.
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Editar Cliente';
$paginaActual = 'clientes';
$error = '';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: listar.php');
    exit;
}

// Obtener datos actuales
try {
    $stmt = $db->prepare("SELECT * FROM clientes WHERE id_cliente = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $cliente = $stmt->fetch();
    
    if (!$cliente) {
        header('Location: listar.php');
        exit;
    }
} catch (PDOException $e) {
    die("Error al consultar el cliente: " . $e->getMessage());
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $telefono  = trim($_POST['telefono'] ?? '');
    
    if (empty($nombre)) {
        $error = 'El nombre o razón social es obligatorio.';
    } else {
        try {
            $stmt = $db->prepare("UPDATE clientes SET nombre = :nombre, direccion = :direccion, telefono = :telefono WHERE id_cliente = :id");
            $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindValue(':direccion', $direccion, PDO::PARAM_STR);
            $stmt->bindValue(':telefono', $telefono, PDO::PARAM_STR);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            header('Location: listar.php?msg=editado');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al actualizar cliente: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Editar Cliente</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Clientes</a> / 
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
                <label for="nombre">Razón Social / Nombre Completo *</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($_POST['nombre'] ?? $cliente['nombre']); ?>" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="direccion">Dirección</label>
                    <input type="text" id="direccion" name="direccion" value="<?php echo htmlspecialchars($_POST['direccion'] ?? $cliente['direccion']); ?>">
                </div>
                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="tel" id="telefono" name="telefono" value="<?php echo htmlspecialchars($_POST['telefono'] ?? $cliente['telefono']); ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label>Cliente desde</label>
                <input type="text" value="<?php echo htmlspecialchars($cliente['fecha_alta']); ?>" disabled style="background:#eee; cursor:not-allowed;">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary-dash">💾 Guardar Cambios</button>
                <a href="listar.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
