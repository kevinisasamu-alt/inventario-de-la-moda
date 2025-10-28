<?php
require_once '../../includes/config.php';
require_once '../../includes/auth_functions.php';
require_once '../../includes/database.php';

// Verificar permisos (solo admin puede eliminar usuarios)
$auth->checkRoleAccess(ROLE_ADMIN);

// Verificar que se haya proporcionado un ID de usuario válido
if (!isset($_GET['id'])) {
    header('Location: manage_users.php');
    exit();
}

$userId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($userId === false || $userId === null) {
    header('Location: manage_users.php');
    exit();
}

// Verificar confirmación
$confirmed = isset($_GET['confirm']) && $_GET['confirm'] === 'true';

// Procesar eliminación si está confirmada
if ($confirmed) {
    try {
        // Obtener información del usuario para registro
        $sql = "SELECT nombre FROM usuarios WHERE id = ?";
        $result = $db->executeQuery($sql, [$userId], 'i');
        $user = $result->fetch_assoc();
        
        // No permitir eliminación del usuario admin principal (ID 1)
        if ($userId == 1) {
            $_SESSION['error'] = 'No se puede eliminar el usuario administrador principal';
            header('Location: manage_users.php');
            exit();
        }
        
        // Eliminar usuario (usamos transacción para seguridad)
        $db->getConnection()->begin_transaction();
        
        // 1. Eliminar registros relacionados en otras tablas (si existen)
        // $db->executeQuery("DELETE FROM tabla_relacionada WHERE user_id = ?", [$userId], 'i');
        
        // 2. Eliminar el usuario
        $sql = "DELETE FROM usuarios WHERE id = ?";
        $db->executeQuery($sql, [$userId], 'i');
        
        $db->getConnection()->commit();
        
        // Registrar acción en logs
        error_log("Usuario eliminado: ID $userId - Nombre: " . ($user['nombre'] ?? 'Desconocido'));
        
        $_SESSION['success'] = 'Usuario eliminado correctamente';
        header('Location: manage_users.php');
        exit();
        
    } catch (Exception $e) {
        $db->getConnection()->rollback();
        error_log("Error al eliminar usuario: " . $e->getMessage());
        $_SESSION['error'] = 'Error al eliminar el usuario';
        header('Location: manage_users.php');
        exit();
    }
}

// Obtener información del usuario para mostrar en la confirmación
try {
    $sql = "SELECT id, nombre, Correo FROM usuarios WHERE id = ?";
    $result = $db->executeQuery($sql, [$userId], 'i');
    $user = $result->fetch_assoc();
    
    if (!$user) {
        $_SESSION['error'] = 'Usuario no encontrado';
        header('Location: manage_users.php');
        exit();
    }
} catch (Exception $e) {
    error_log("Error al obtener usuario: " . $e->getMessage());
    $_SESSION['error'] = 'Error al obtener información del usuario';
    header('Location: manage_users.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Eliminar Usuario - Sistema de Inventario</title>
  <link rel="stylesheet" href="../../css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

  <?php include '../../menu.php'; ?>

  <main class="container main-content">
    <div class="card">
      <h1 class="page-title"><i class="fas fa-user-times"></i> Eliminar Usuario</h1>
      
      <div class="alert alert-warning">
        <h3><i class="fas fa-exclamation-triangle"></i> ¿Está seguro que desea eliminar este usuario?</h3>
        <p>Esta acción no se puede deshacer y se perderán todos los datos asociados al usuario.</p>
        
        <div class="user-details" style="margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 5px;">
          <p><strong>ID:</strong> <?php echo htmlspecialchars($user['id']); ?></p>
          <p><strong>Nombre:</strong> <?php echo htmlspecialchars($user['nombre']); ?></p>
          <p><strong>Email:</strong> <?php echo htmlspecialchars($user['Correo']); ?></p>
        </div>
        
        <div class="confirmation-actions" style="display: flex; gap: 10px;">
          <a href="delete_user.php?id=<?php echo $userId; ?>&confirm=true" class="btn btn-danger">
            <i class="fas fa-trash-alt"></i> Sí, eliminar
          </a>
          <a href="manage_users.php" class="btn btn-secondary">
            <i class="fas fa-times"></i> Cancelar
          </a>
        </div>
      </div>
    </div>
  </main>

  <?php include '../../footer.php'; ?>

</body>
</html>