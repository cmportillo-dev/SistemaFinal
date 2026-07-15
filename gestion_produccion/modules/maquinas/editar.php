<?php
/**
 * modules/maquinas/editar.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Editar Máquina';
$paginaActual = 'maquinas';
$error = '';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: listar.php');
    exit;
}

try {
    $stmt = $db->prepare("SELECT * FROM maquinas WHERE id_maquina = :id");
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
    $tipo = trim($_POST['tipo'] ?? '');
    $estado = trim($_POST['estado'] ?? '');
    
    if (empty($nombre) || empty($tipo) || empty($estado)) {
        $error = 'Todos los campos son obligatorios.';
    } else {
        try {
            $stmt = $db->prepare("UPDATE maquinas SET nombre = :nombre, tipo = :tipo, estado = :estado WHERE id_maquina = :id");
            $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindValue(':tipo', $tipo, PDO::PARAM_STR);
            $stmt->bindValue(':estado', $estado, PDO::PARAM_STR);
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
            <h1 class="content-title">Editar Máquina</h1>
            <div class="breadcrumb">
                <a href="../../panel_admin.php">Dashboard</a> / 
                <a href="listar.php">Máquinas</a> / 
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
                <label for="nombre">Nombre de la Máquina *</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($_POST['nombre'] ?? $registro['nombre']); ?>" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="tipo">Tipo / Categoría *</label>
                    <input type="text" id="tipo" name="tipo" value="<?php echo htmlspecialchars($_POST['tipo'] ?? $registro['tipo']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="estado">Estado *</label>
                    <?php $est = $_POST['estado'] ?? $registro['estado']; ?>
                    <select id="estado" name="estado" required>
                        <option value="activa" <?php echo $est === 'activa' ? 'selected' : ''; ?>>Activa</option>
                        <option value="inactiva" <?php echo $est === 'inactiva' ? 'selected' : ''; ?>>Inactiva</option>
                        <option value="mantenimiento" <?php echo $est === 'mantenimiento' ? 'selected' : ''; ?>>En Mantenimiento</option>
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
