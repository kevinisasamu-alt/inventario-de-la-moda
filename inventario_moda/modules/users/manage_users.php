<?php
require_once '../../includes/config.php';
require_once '../../includes/auth_functions.php';
require_once '../../includes/database.php';

$auth->checkRoleAccess(ROLE_ADMIN);

// Paginación
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Búsqueda
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Consulta base
$sql = "SELECT u.id, u.nombre, u.Correo, r.nombre as rol 
        FROM usuarios u 
        JOIN roles r ON u.id_role = r.id 
        WHERE 1=1";

$params = [];
$types = '';

// Aplicar filtros
if (!empty($search)) {
    $sql .= " AND (u.nombre LIKE ? OR u.Correo LIKE ? OR r.nombre LIKE ?)";
    $searchTerm = "%$search%";
    $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
    $types .= 'sss';
}

// Consulta para contar total de registros
$countSql = str_replace('u.id, u.nombre, u.Correo, r.nombre as rol', 'COUNT(*) as total', $sql);
$countResult = $db->executeQuery($countSql, $params, $types);
$totalItems = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalItems / $perPage);

// Consulta principal con paginación
$sql .= " ORDER BY u.nombre LIMIT ? OFFSET ?";
$params = array_merge($params, [$perPage, $offset]);
$types .= 'ii';

$result = $db->executeQuery($sql, $params, $types);
$users = $result->fetch_all(MYSQLI_ASSOC);

// Obtener roles para el formulario de agregar
$roles = [];
$rolesResult = $db->executeQuery("SELECT id, nombre FROM roles WHERE id > 1"); // No mostrar admin
while ($row = $rolesResult->fetch_assoc()) {
    $roles[$row['id']] = $row['nombre'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestionar Usuarios - Sistema de Inventario</title>
  <link rel="stylesheet" href="../../css/style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

  <?php include '../../menu.php'; ?>

  <main class="contenedor">
    <h1>Gestión de Usuarios</h1>
    
    <!-- Formulario para agregar nuevo usuario -->
    <div class="card" style="margin-bottom: 30px; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
      <h2 style="margin-top: 0;">Agregar Nuevo Usuario</h2>
      <form method="POST" action="add_user.php" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px;">
        <div class="form-group">
          <label for="name">Nombre</label>
          <input type="text" id="name" name="name" required>
        </div>
        
        <div class="form-group">
          <label for="email">Correo Electrónico</label>
          <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
          <label for="password">Contraseña</label>
          <input type="password" id="password" name="password" required>
        </div>
        
        <div class="form-group">
          <label for="role">Rol</label>
          <select id="role" name="role" required>
            <option value="">Seleccione...</option>
            <?php foreach ($roles as $id => $name): ?>
              <option value="<?php echo $id; ?>"><?php echo htmlspecialchars($name); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        
        <div class="form-group" style="align-self: flex-end;">
          <button type="submit" style="width: 100%;">Agregar Usuario</button>
        </div>
      </form>
    </div>
    
    <!-- Filtros y búsqueda -->
    <form method="GET" class="filter-form" style="margin-bottom: 20px;">
      <div style="display: flex; gap: 10px;">
        <div class="form-group" style="flex: 1;">
          <input type="text" name="search" placeholder="Buscar usuarios..." value="<?php echo htmlspecialchars($search); ?>">
        </div>
        
        <div class="form-group">
          <button type="submit">Buscar</button>
          <a href="manage_users.php" class="button" style="margin-left: 10px;">Limpiar</a>
        </div>
      </div>
    </form>
    
    <!-- Tabla de usuarios -->
    <div class="table-responsive" style="overflow-x: auto;">
      <table style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="background-color: #2c3e50; color: white;">
            <th style="padding: 10px; text-align: left;">Nombre</th>
            <th style="padding: 10px; text-align: left;">Correo</th>
            <th style="padding: 10px; text-align: left;">Rol</th>
            <th style="padding: 10px; text-align: center;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($users)): ?>
            <tr>
              <td colspan="4" style="text-align: center; padding: 15px;">
                No se encontraron usuarios
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($users as $user): ?>
              <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 10px;"><?php echo htmlspecialchars($user['nombre']); ?></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($user['Correo']); ?></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($user['rol']); ?></td>
                <td style="padding: 10px; text-align: center;">
                  <a href="edit_user.php?id=<?php echo $user['id']; ?>" style="color: #3498db; margin-right: 10px;">Editar</a>
                  <a href="delete_user.php?id=<?php echo $user['id']; ?>" style="color: #e74c3c;" onclick="return confirm('¿Está seguro de eliminar este usuario?')">Eliminar</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
    
    <!-- Paginación -->
    <?php if ($totalPages > 1): ?>
    <div class="pagination" style="margin-top: 20px; display: flex; justify-content: center; gap: 5px;">
      <?php if ($page > 1): ?>
        <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>" class="button">Anterior</a>
      <?php endif; ?>
      
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" class="button <?php echo $i == $page ? 'active' : ''; ?>">
          <?php echo $i; ?>
        </a>
      <?php endfor; ?>
      
      <?php if ($page < $totalPages): ?>
        <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>" class="button">Siguiente</a>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </main>

  <?php include '../../footer.php'; ?>

</body>
</html>