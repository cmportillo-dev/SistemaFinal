<?php
/**
 * modules/empleados/crear.php
 * Formulario para crear un nuevo empleado (solo datos del empleado, no crea usuario).
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Nuevo Empleado';
$paginaActual = 'empleados';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $puesto = trim($_POST['puesto'] ?? '');
    $turno  = trim($_POST['turno'] ?? '');
    
    if (empty($nombre) || empty($puesto) || empty($turno)) {
        $error = 'Todos los campos marcados con * son obligatorios.';
    } else {
        try {
            $db = getDB();
            $stmt = $db->prepare("INSERT INTO empleados (nombre, puesto, turno, fecha_alta) VALUES (:nombre, :puesto, :turno, CURDATE())");
            $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindValue(':puesto', $puesto, PDO::PARAM_STR);
            $stmt->bindValue(':turno', $turno, PDO::PARAM_STR);
            $stmt->execute();
            
            header('Location: listar.php?msg=creado');
            exit;
        } catch (PDOException $e) {
            $error = 'Error al crear empleado: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content">
    <div class="content-header">
        <div>
            <h1 class="content-title">Nuevo Empleado</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Empleados</a> / 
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
                <label for="nombre">Nombre Completo *</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>" required autofocus>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="puesto">Puesto *</label>
                    <input type="text" id="puesto" name="puesto" placeholder="Ej: Soldador, Tornero" value="<?php echo htmlspecialchars($_POST['puesto'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="turno">Turno *</label>
                    <select id="turno" name="turno" required>
                        <option value="">Seleccionar...</option>
                        <option value="Mañana" <?php echo (($_POST['turno'] ?? '') === 'Mañana') ? 'selected' : ''; ?>>Mañana</option>
                        <option value="Tarde" <?php echo (($_POST['turno'] ?? '') === 'Tarde') ? 'selected' : ''; ?>>Tarde</option>
                        <option value="Noche" <?php echo (($_POST['turno'] ?? '') === 'Noche') ? 'selected' : ''; ?>>Noche</option>
                    </select>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary-dash">💾 Guardar Empleado</button>
                <a href="listar.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
