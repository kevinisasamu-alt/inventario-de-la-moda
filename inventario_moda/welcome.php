<?php
require_once 'includes/config.php';
require_once 'includes/auth_functions.php';

// Verificar si el usuario está autenticado
if (!$auth->isLoggedIn()) {
    header('Location: auth/login.php');
    exit();
}

// Obtener estadísticas para el dashboard
$db = new Database();
$stats = [];
try {
    // Total productos en inventario
    $result = $db->executeQuery("SELECT COUNT(*) as total FROM inventario");
    $stats['total_products'] = $result->fetch_assoc()['total'];

    // Total valor del inventario
    $result = $db->executeQuery("SELECT SUM(cantidad * valor) as total FROM inventario");
    $stats['inventory_value'] = $result->fetch_assoc()['total'] ?? 0;

    // Productos bajos en stock (menos de 5 unidades)
    $result = $db->executeQuery("SELECT COUNT(*) as total FROM inventario WHERE cantidad < 5");
    $stats['low_stock'] = $result->fetch_assoc()['total'];

    // Total usuarios
    $result = $db->executeQuery("SELECT COUNT(*) as total FROM usuarios");
    $stats['total_users'] = $result->fetch_assoc()['total'];

    // Últimas salidas registradas
    $result = $db->executeQuery("SELECT s.fecha, s.Descripcion, i.nombre as producto, u.nombre as usuario 
                                FROM salidas s
                                JOIN inventario i ON s.id_inventario = i.id
                                JOIN usuarios u ON s.id_usuario = u.id
                                ORDER BY s.fecha DESC, s.id DESC
                                LIMIT 5");
    $stats['recent_outputs'] = $result->fetch_all(MYSQLI_ASSOC);
} catch (Exception $e) {
    error_log("Error al obtener estadísticas: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Sistema de Inventario de Moda</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
  <header>
    <div class="container header-content">
      <div class="header-title">
        <h1>Sistema de Inventario de Moda</h1>
        <p>Panel de control principal</p>
      </div>
      <div class="header-actions">
        <a href="auth/logout.php" class="btn btn-primary">
          <i class="fas fa-sign-out-alt"></i> Cerrar sesión
        </a>
      </div>
    </div>
  </header>

  <?php include 'menu.php'; ?>

  <main class="container main-content">
    <h1 class="page-title">Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></h1>
    
    <!-- Estadísticas rápidas -->
    <div class="dashboard-stats">
      <div class="stat-card">
        <h3><i class="fas fa-boxes"></i> Productos</h3>
        <p><?php echo number_format($stats['total_products']); ?></p>
      </div>
      <div class="stat-card">
        <h3><i class="fas fa-dollar-sign"></i> Valor Inventario</h3>
        <p>$<?php echo number_format($stats['inventory_value'], 2); ?></p>
      </div>
      <div class="stat-card">
        <h3><i class="fas fa-exclamation-triangle"></i> Stock Bajo</h3>
        <p><?php echo number_format($stats['low_stock']); ?></p>
      </div>
      <div class="stat-card">
        <h3><i class="fas fa-users"></i> Usuarios</h3>
        <p><?php echo number_format($stats['total_users']); ?></p>
      </div>
    </div>

    <!-- Paneles de acceso rápido -->
    <div class="panels">
      <?php if ($_SESSION['usuario_rol_id'] == ROLE_ADMIN || $_SESSION['usuario_rol_id'] == ROLE_RECEPTOR): ?>
      <a href="modules/inventory/add_product.php" class="panel">
        <i class="fas fa-plus-circle"></i>
        <h3>Agregar Producto</h3>
        <p>Registrar nuevos artículos en el inventario</p>
      </a>
      <?php endif; ?>
      
      <a href="modules/inventory/view_inventory.php" class="panel">
        <i class="fas fa-clipboard-list"></i>
        <h3>Ver Inventario</h3>
        <p>Explora todos los productos disponibles</p>
      </a>
      
      <?php if ($_SESSION['usuario_rol_id'] == ROLE_ADMIN || $_SESSION['usuario_rol_id'] == ROLE_DESPACHADOR): ?>
      <a href="modules/inventory/register_output.php" class="panel">
        <i class="fas fa-truck"></i>
        <h3>Registrar Salida</h3>
        <p>Gestionar despachos de productos</p>
      </a>
      <?php endif; ?>
      
      <?php if ($_SESSION['usuario_rol_id'] == ROLE_ADMIN): ?>
      <a href="modules/users/manage_users.php" class="panel">
        <i class="fas fa-user-cog"></i>
        <h3>Gestionar Usuarios</h3>
        <p>Administra los usuarios del sistema</p>
      </a>
      <?php endif; ?>
    </div>

    <!-- Últimas salidas registradas -->
    <?php if (!empty($stats['recent_outputs']) && ($_SESSION['usuario_rol_id'] == ROLE_ADMIN || $_SESSION['usuario_rol_id'] == ROLE_DESPACHADOR)): ?>
    <div class="card mt-30">
      <h2><i class="fas fa-history"></i> Últimas Salidas Registradas</h2>
      
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>Fecha</th>
              <th>Producto</th>
              <th>Descripción</th>
              <th>Registrado por</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($stats['recent_outputs'] as $output): ?>
            <tr>
              <td><?php echo htmlspecialchars($output['fecha']); ?></td>
              <td><?php echo htmlspecialchars($output['producto']); ?></td>
              <td><?php echo htmlspecialchars($output['Descripcion']); ?></td>
              <td><?php echo htmlspecialchars($output['usuario']); ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      
      <div class="text-right">
        <a href="modules/inventory/output_history.php" class="btn btn-primary">
          Ver historial completo
        </a>
      </div>
    </div>
    <?php endif; ?>
  </main>

  <?php include 'footer.php'; ?>
</body>
</html>