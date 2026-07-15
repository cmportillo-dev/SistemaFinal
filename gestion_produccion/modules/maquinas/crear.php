<?php
/**
 * modules/maquinas/crear.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Nueva Máquina';
$paginaActual = 'maquinas';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $tipo = trim($_POST['tipo'] ?? '');
    $estado = trim($_POST['estado'] ?? '');
    
    if (empty($nombre) || empty($tipo) || empty($estado)) {
        $error = 'Todos los campos son obligatorios.';
    } else {
        try {
            $db = getDB();
            $stmt = $db->prepare("INSERT INTO maquinas (nombre, tipo, estado) VALUES (:nombre, :tipo, :estado)");
            $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindValue(':tipo', $tipo, PDO::PARAM_STR);
            $stmt->bindValue(':estado', $estado, PDO::PARAM_STR);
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
            <h1 class="content-title">Nueva Máquina</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Máquinas</a> / 
                <span>Nueva</span>
            </div>
        </div>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="crear.php">
            <div class="form-group">
                <label for="nombre">Nombre de la Máquina *</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>" required autofocus>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="tipo">Tipo / Categoría *</label>
                    <input type="text" id="tipo" name="tipo" placeholder="Ej: Torno CNC, Fresadora" value="<?php echo htmlspecialchars($_POST['tipo'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="estado">Estado Inicial *</label>
                    <select id="estado" name="estado" required>
                        <option value="activa" <?php echo (($_POST['estado'] ?? '') === 'activa') ? 'selected' : ''; ?>>Activa</option>
                        <option value="inactiva" <?php echo (($_POST['estado'] ?? '') === 'inactiva') ? 'selected' : ''; ?>>Inactiva</option>
                        <option value="mantenimiento" <?php echo (($_POST['estado'] ?? '') === 'mantenimiento') ? 'selected' : ''; ?>>En Mantenimiento</option>
                    </select>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary-dash">💾 Guardar Máquina</button>
                <a href="listar.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
