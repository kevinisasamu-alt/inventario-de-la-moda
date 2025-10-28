<?php
require_once '../../includes/config.php';
require_once '../../includes/auth_functions.php';
require_once '../../includes/database.php';

// Verificar permisos (solo admin puede eliminar productos)
$auth->checkRoleAccess(ROLE_ADMIN);

// Verificar que se haya proporcionado un ID de producto válido
if (!isset($_GET['id'])) {
    $_SESSION['error'] = 'ID de producto no proporcionado';
    header('Location: view_inventory.php');
    exit();
}

$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($productId === false || $productId === null) {
    $_SESSION['error'] = 'ID de producto no válido';
    header('Location: view_inventory.php');
    exit();
}

// Verificar confirmación
$confirmed = isset($_GET['confirm']) && $_GET['confirm'] === 'true';

// Procesar eliminación si está confirmada
if ($confirmed) {
    try {
        // Obtener información del producto para registro/log
        $sql = "SELECT nombre, referencia FROM inventario WHERE id = ?";
        $result = $db->executeQuery($sql, [$productId], 'i');
        $product = $result->fetch_assoc();
        
        // Iniciar transacción para seguridad
        $db->getConnection()->begin_transaction();
        
        // 1. Verificar si hay registros relacionados en salidas
        $sqlCheck = "SELECT COUNT(*) as total FROM salidas WHERE id_inventario = ?";
        $resultCheck = $db->executeQuery($sqlCheck, [$productId], 'i');
        $hasRelatedRecords = $resultCheck->fetch_assoc()['total'] > 0;
        
        if ($hasRelatedRecords) {
            // Opción 1: No permitir eliminación si hay registros relacionados
            $_SESSION['error'] = 'No se puede eliminar el producto porque tiene registros de salida asociados';
            header('Location: view_inventory.php');
            exit();
            
            /* Opción 2: Eliminar en cascada (descomentar si se desea esta opción)
            $db->executeQuery("DELETE FROM salidas WHERE id_inventario = ?", [$productId], 'i');
            */
        }
        
        // 2. Eliminar el producto
        $sql = "DELETE FROM inventario WHERE id = ?";
        $db->executeQuery($sql, [$productId], 'i');
        
        $db->getConnection()->commit();
        
        // Registrar acción en logs
        error_log("Producto eliminado: ID $productId - Ref: ".$product['referencia']." - Nombre: ".$product['nombre']);
        
        $_SESSION['success'] = 'Producto eliminado correctamente';
        header('Location: view_inventory.php');
        exit();
        
    } catch (Exception $e) {
        $db->getConnection()->rollback();
        error_log("Error al eliminar producto: " . $e->getMessage());
        $_SESSION['error'] = 'Error al eliminar el producto: ' . $e->getMessage();
        header('Location: view_inventory.php');
        exit();
    }
}

// Obtener información del producto para mostrar en la confirmación
try {
    $sql = "SELECT i.id, i.nombre, i.referencia, i.cantidad, c.nombre as categoria 
            FROM inventario i 
            JOIN categoria c ON i.id_categoria = c.id 
            WHERE i.id = ?";
    $result = $db->executeQuery($sql, [$productId], 'i');
    $product = $result->fetch_assoc();
    
    if (!$product) {
        $_SESSION['error'] = 'Producto no encontrado';
        header('Location: view_inventory.php');
        exit();
    }
} catch (Exception $e) {
    error_log("Error al obtener producto: " . $e->getMessage());
    $_SESSION['error'] = 'Error al obtener información del producto';
    header('Location: view_inventory.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Eliminar Producto - Sistema de Inventario</title>
  <link rel="stylesheet" href="../../css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

  <?php include '../../menu.php'; ?>

  <main class="container main-content">
    <div class="card">
      <h1 class="page-title"><i class="fas fa-trash-alt"></i> Eliminar Producto</h1>
      
      <div class="alert alert-warning">
        <h3><i class="fas fa-exclamation-triangle"></i> ¿Está seguro que desea eliminar este producto?</h3>
        <p>Esta acción no se puede deshacer y todos los datos asociados se perderán permanentemente.</p>
        
        <div class="product-details" style="margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 5px;">
          <p><strong>Referencia:</strong> <?php echo htmlspecialchars($product['referencia']); ?></p>
          <p><strong>Nombre:</strong> <?php echo htmlspecialchars($product['nombre']); ?></p>
          <p><strong>Categoría:</strong> <?php echo htmlspecialchars($product['categoria']); ?></p>
          <p><strong>Stock actual:</strong> <?php echo htmlspecialchars($product['cantidad']); ?></p>
        </div>
        
        <?php if (isset($hasRelatedRecords) && $hasRelatedRecords): ?>
        <div class="alert alert-danger" style="margin-top: 15px;">
          <p><i class="fas fa-exclamation-circle"></i> <strong>Advertencia:</strong> Este producto tiene registros de salida asociados.</p>
          <p>Si lo elimina, esos registros quedarán sin referencia al producto original.</p>
        </div>
        <?php endif; ?>
        
        <div class="confirmation-actions" style="display: flex; gap: 10px; margin-top: 20px;">
          <a href="delete_product.php?id=<?php echo $productId; ?>&confirm=true" class="btn btn-danger">
            <i class="fas fa-trash-alt"></i> Sí, eliminar
          </a>
          <a href="view_inventory.php" class="btn btn-secondary">
            <i class="fas fa-times"></i> Cancelar
          </a>
        </div>
      </div>
    </div>
  </main>

  <?php include '../../footer.php'; ?>

</body>
</html>