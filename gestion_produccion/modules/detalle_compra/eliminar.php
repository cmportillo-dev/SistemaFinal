<?php
/**
 * modules/detalle_compra/eliminar.php
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Eliminar Detalle de Compra';
$paginaActual = 'detalle_compra';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: listar.php');
    exit;
}

try {
    $stmt = $db->prepare("SELECT * FROM detalle_compra WHERE id_detalle_compra = :id");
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
        
        // 1. Restar el stock del material (revertir la compra)
        $stmtRestar = $db->prepare("UPDATE materiales SET stock_actual = stock_actual - :cant WHERE id_material = :id_mat");
        $stmtRestar->bindValue(':cant', $registro['cantidad'], PDO::PARAM_STR);
        $stmtRestar->bindValue(':id_mat', $registro['id_material'], PDO::PARAM_INT);
        $stmtRestar->execute();
        
        // 2. Restar el subtotal a la orden de compra
        $stmtOrd = $db->prepare("UPDATE ordenes_compra SET total = total - :sub WHERE id_compra = :id_compra");
        $stmtOrd->bindValue(':sub', $registro['subtotal'], PDO::PARAM_STR);
        $stmtOrd->bindValue(':id_compra', $registro['id_compra'], PDO::PARAM_INT);
        $stmtOrd->execute();
        
        // 3. Eliminar el detalle
        $stmtDel = $db->prepare("DELETE FROM detalle_compra WHERE id_detalle_compra = :id");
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
        <h2 class="confirm-title">¿Eliminar Detalle de Compra?</h2>
        <p class="confirm-text">
            Estás a punto de eliminar el detalle de compra <strong>#<?php echo $id; ?></strong>.<br>
            Esto <strong>restará</strong> el material del stock actual y ajustará el total de la orden.<br>
            Esta acción no se puede deshacer.
        </p>
        
        <form method="POST" action="eliminar.php?id=<?php echo $id; ?>" class="confirm-actions">
            <button type="submit" name="confirmar" value="1" class="btn btn-danger">🗑️ Sí, Eliminar</button>
            <a href="listar.php" class="btn btn-outline">Cancelar</a>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
