<?php
/**
 * modules/costos/eliminar.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Eliminar Costo';
$paginaActual = 'costos';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: listar.php');
    exit;
}

try {
    $stmt = $db->prepare("SELECT * FROM costos WHERE id_costo = :id");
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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    try {
        $stmt = $db->prepare("DELETE FROM costos WHERE id_costo = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        header('Location: listar.php?msg=eliminado');
        exit;
    } catch (PDOException $e) {
        die("Error al eliminar: " . $e->getMessage());
    }
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content" style="display:flex; justify-content:center; align-items:center;">
    <div class="confirm-card">
        <div class="confirm-icon">⚠️</div>
        <h2 class="confirm-title">¿Eliminar Registro de Costo?</h2>
        <p class="confirm-text">
            Estás a punto de eliminar el registro de costo <strong>#<?php echo $id; ?></strong> (Orden #<?php echo $registro['id_orden']; ?>).<br>
            Esta acción no se puede deshacer.
        </p>
        
        <form method="POST" action="eliminar.php?id=<?php echo $id; ?>" class="confirm-actions">
            <button type="submit" name="confirmar" value="1" class="btn btn-danger">🗑️ Sí, Eliminar</button>
            <a href="listar.php" class="btn btn-outline">Cancelar</a>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
