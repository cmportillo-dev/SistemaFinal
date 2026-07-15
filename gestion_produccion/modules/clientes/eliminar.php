<?php
/**
 * modules/clientes/eliminar.php
 * Eliminar un cliente con confirmación.
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

requerirRol(['admin']);

$titulo = 'Eliminar Cliente';
$paginaActual = 'clientes';
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: listar.php');
    exit;
}

// Verificar si existe y obtener nombre
try {
    $stmt = $db->prepare("SELECT nombre FROM clientes WHERE id_cliente = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $cliente = $stmt->fetch();
    
    if (!$cliente) {
        header('Location: listar.php');
        exit;
    }
    
    // Verificar integridad referencial ANTES de preguntar confirmación
    // 1. ¿Tiene usuario asociado?
    $stmtUser = $db->prepare("SELECT id_usuario FROM usuarios WHERE id_cliente = :id");
    $stmtUser->bindValue(':id', $id, PDO::PARAM_INT);
    $stmtUser->execute();
    $tieneUsuario = $stmtUser->fetch();
    
    // 2. ¿Tiene órdenes de producción?
    $stmtOrden = $db->prepare("SELECT id_orden FROM ordenes_produccion WHERE id_cliente = :id LIMIT 1");
    $stmtOrden->bindValue(':id', $id, PDO::PARAM_INT);
    $stmtOrden->execute();
    $tieneOrdenes = $stmtOrden->fetch();
    
    if ($tieneUsuario || $tieneOrdenes) {
        header('Location: listar.php?error=integridad');
        exit;
    }
    
} catch (PDOException $e) {
    die("Error en validación: " . $e->getMessage());
}

// Si se confirma la eliminación (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    try {
        $stmt = $db->prepare("DELETE FROM clientes WHERE id_cliente = :id");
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
        <h2 class="confirm-title">¿Eliminar Cliente?</h2>
        <p class="confirm-text">
            Estás a punto de eliminar al cliente <strong><?php echo htmlspecialchars($cliente['nombre']); ?></strong>.<br>
            Esta acción no se puede deshacer.
        </p>
        
        <form method="POST" action="eliminar.php?id=<?php echo $id; ?>" class="confirm-actions">
            <button type="submit" name="confirmar" value="1" class="btn btn-danger">🗑️ Sí, Eliminar</button>
            <a href="listar.php" class="btn btn-outline">Cancelar</a>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
