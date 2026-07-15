<?php
/**
 * modules/consumo_materiales/eliminar.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Eliminar Consumo';
$paginaActual = 'consumo_materiales';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: listar.php');
    exit;
}

try {
    $stmt = $db->prepare("SELECT * FROM consumo_materiales WHERE id_consumo = :id");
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
        $db->beginTransaction();
        
        // 1. Restaurar el stock del material
        $stmtRestaurar = $db->prepare("UPDATE materiales SET stock_actual = stock_actual + :cant WHERE id_material = :id_mat");
        $stmtRestaurar->bindValue(':cant', $registro['cantidad_usada'], PDO::PARAM_STR);
        $stmtRestaurar->bindValue(':id_mat', $registro['id_material'], PDO::PARAM_INT);
        $stmtRestaurar->execute();
        
        // 2. Eliminar el consumo
        $stmtDel = $db->prepare("DELETE FROM consumo_materiales WHERE id_consumo = :id");
        $stmtDel->bindValue(':id', $id, PDO::PARAM_INT);
        $stmtDel->execute();
        
        $db->commit();
        header('Location: listar.php?msg=eliminado');
        exit;
    } catch (PDOException $e) {
        $db->rollBack();
        die("Error al eliminar: " . $e->getMessage());
    }
}

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/sidebar.php';
?>

<main class="main-content" style="display:flex; justify-content:center; align-items:center;">
    <div class="confirm-card">
        <div class="confirm-icon">⚠️</div>
        <h2 class="confirm-title">¿Eliminar Consumo?</h2>
        <p class="confirm-text">
            Estás a punto de eliminar el consumo <strong>#<?php echo $id; ?></strong>.<br>
            Esto <strong>devolverá</strong> la cantidad consumida al stock del material.<br>
            Esta acción no se puede deshacer.
        </p>
        
        <form method="POST" action="eliminar.php?id=<?php echo $id; ?>" class="confirm-actions">
            <button type="submit" name="confirmar" value="1" class="btn btn-danger">🗑️ Sí, Eliminar</button>
            <a href="listar.php" class="btn btn-outline">Cancelar</a>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
