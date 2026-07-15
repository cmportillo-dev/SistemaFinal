<?php
/**
 * modules/empleados/editar.php
 * Formulario para editar un empleado existente.
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Editar Empleado';
$paginaActual = 'empleados';
$error = '';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: listar.php');
    exit;
}

// Obtener datos actuales
try {
    $stmt = $db->prepare("SELECT * FROM empleados WHERE id_empleado = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $empleado = $stmt->fetch();
    
    if (!$empleado) {
        header('Location: listar.php');
        exit;
    }
} catch (PDOException $e) {
    die("Error al consultar el empleado: " . $e->getMessage());
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $puesto = trim($_POST['puesto'] ?? '');
    $turno  = trim($_POST['turno'] ?? '');
    
    if (empty($nombre) || empty($puesto) || empty($turno)) {
        $error = 'Todos los campos marcados con * son obligatorios.';
    } else {
        try {
            $stmt = $db->prepare("UPDATE empleados SET nombre = :nombre, puesto = :puesto, turno = :turno WHERE id_empleado = :id");
            $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindValue(':puesto', $puesto, PDO::PARAM_STR);
            $stmt->bindValue(':turno', $turno, PDO::PARAM_STR);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            header('Location: listar.php?msg=editado');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al actualizar empleado: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Editar Empleado</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Empleados</a> / 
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
                <label for="nombre">Nombre Completo *</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($_POST['nombre'] ?? $empleado['nombre']); ?>" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="puesto">Puesto *</label>
                    <input type="text" id="puesto" name="puesto" value="<?php echo htmlspecialchars($_POST['puesto'] ?? $empleado['puesto']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="turno">Turno *</label>
                    <?php $turnoSeleccionado = $_POST['turno'] ?? $empleado['turno']; ?>
                    <select id="turno" name="turno" required>
                        <option value="">Seleccionar...</option>
                        <option value="Mañana" <?php echo $turnoSeleccionado === 'Mañana' ? 'selected' : ''; ?>>Mañana</option>
                        <option value="Tarde" <?php echo $turnoSeleccionado === 'Tarde' ? 'selected' : ''; ?>>Tarde</option>
                        <option value="Noche" <?php echo $turnoSeleccionado === 'Noche' ? 'selected' : ''; ?>>Noche</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label>Fecha de Alta</label>
                <input type="text" value="<?php echo htmlspecialchars($empleado['fecha_alta']); ?>" disabled style="background:#eee; cursor:not-allowed;">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary-dash">💾 Guardar Cambios</button>
                <a href="listar.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
