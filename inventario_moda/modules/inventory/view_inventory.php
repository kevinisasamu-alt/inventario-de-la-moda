<?php
require_once '../../includes/config.php';
require_once '../../includes/auth_functions.php';
require_once '../../includes/database.php';

$auth->checkRoleAccess(ROLE_RECEPTOR); // Todos los roles pueden ver el inventario

// Paginación
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Búsqueda y filtrado
$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Consulta base
$sql = "SELECT i.id, i.nombre, i.descripcion, i.referencia, i.cantidad, i.valor, c.nombre as categoria 
        FROM inventario i 
        JOIN categoria c ON i.id_categoria = c.id 
        WHERE 1=1";

$params = [];
$types = '';

// Aplicar filtros
if (!empty($search)) {
    $sql .= " AND (i.nombre LIKE ? OR i.descripcion LIKE ? OR i.referencia LIKE ?)";
    $searchTerm = "%$search%";
    $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm]);
    $types .= 'sss';
}

if ($category > 0) {
    $sql .= " AND i.id_categoria = ?";
    $params[] = $category;
    $types .= 'i';
}

// Consulta para contar total de registros
$countSql = str_replace('i.id, i.nombre, i.descripcion, i.referencia, i.cantidad, i.valor, c.nombre as categoria', 'COUNT(*) as total', $sql);
$countResult = $db->executeQuery($countSql, $params, $types);
$totalItems = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalItems / $perPage);

// Consulta principal con paginación
$sql .= " ORDER BY i.nombre LIMIT ? OFFSET ?";
$params = array_merge($params, [$perPage, $offset]);
$types .= 'ii';

$result = $db->executeQuery($sql, $params, $types);
$products = $result->fetch_all(MYSQLI_ASSOC);

// Obtener categorías para el filtro
$categories = [];
$catResult = $db->executeQuery("SELECT id, nombre FROM categoria");
while ($row = $catResult->fetch_assoc()) {
    $categories[$row['id']] = $row['nombre'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inventario - Sistema de Inventario</title>
  <link rel="stylesheet" href="../../css/style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

  <?php include '../../menu.php'; ?>

  <main class="contenedor">
    <h1>Inventario de Productos</h1>
    
    <!-- Filtros y búsqueda -->
    <form method="GET" class="filter-form" style="margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
      <div class="form-group">
        <input type="text" name="search" placeholder="Buscar..." value="<?php echo htmlspecialchars($search); ?>">
      </div>
      
      <div class="form-group">
        <select name="category">
          <option value="0">Todas las categorías</option>
          <?php foreach ($categories as $id => $name): ?>
            <option value="<?php echo $id; ?>" <?php echo $category == $id ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars($name); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      
      <div class="form-group">
        <button type="submit">Filtrar</button>
        <a href="view_inventory.php" class="button" style="margin-left: 10px;">Limpiar</a>
      </div>
    </form>
    
    <!-- Tabla de productos -->
    <div class="table-responsive" style="overflow-x: auto;">
      <table style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="background-color: #2c3e50; color: white;">
            <th style="padding: 10px; text-align: left;">Referencia</th>
            <th style="padding: 10px; text-align: left;">Nombre</th>
            <th style="padding: 10px; text-align: left;">Categoría</th>
            <th style="padding: 10px; text-align: right;">Cantidad</th>
            <th style="padding: 10px; text-align: right;">Valor Unitario</th>
            <th style="padding: 10px; text-align: right;">Valor Total</th>
            <?php if ($_SESSION['usuario_rol_id'] == ROLE_ADMIN): ?>
              <th style="padding: 10px; text-align: center;">Acciones</th>
            <?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($products)): ?>
            <tr>
              <td colspan="<?php echo $_SESSION['usuario_rol_id'] == ROLE_ADMIN ? 7 : 6; ?>" style="text-align: center; padding: 15px;">
                No se encontraron productos
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($products as $product): ?>
              <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 10px;"><?php echo htmlspecialchars($product['referencia']); ?></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($product['nombre']); ?></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($product['categoria']); ?></td>
                <td style="padding: 10px; text-align: right;"><?php echo number_format($product['cantidad']); ?></td>
                <td style="padding: 10px; text-align: right;">$<?php echo number_format($product['valor'], 2); ?></td>
                <td style="padding: 10px; text-align: right;">$<?php echo number_format($product['cantidad'] * $product['valor'], 2); ?></td>
                <?php if ($_SESSION['usuario_rol_id'] == ROLE_ADMIN): ?>
                  <td style="padding: 10px; text-align: center;">
                    <a href="edit_product.php?id=<?php echo $product['id']; ?>" style="color: #3498db; margin-right: 10px;">Editar</a>
                    <a href="delete_product.php?id=<?php echo $product['id']; ?>" style="color: #e74c3c;" onclick="return confirm('¿Está seguro de eliminar este producto?')">Eliminar</a>
                  </td>
                <?php endif; ?>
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
        <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo $category; ?>" class="button">Anterior</a>
      <?php endif; ?>
      
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo $category; ?>" class="button <?php echo $i == $page ? 'active' : ''; ?>">
          <?php echo $i; ?>
        </a>
      <?php endfor; ?>
      
      <?php if ($page < $totalPages): ?>
        <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo $category; ?>" class="button">Siguiente</a>
      <?php endif; ?>
    </div>
    <?php endif; ?>
    
    <!-- Botón para exportar (solo admin) -->
    <?php if ($_SESSION['usuario_rol_id'] == ROLE_ADMIN): ?>
    <div style="margin-top: 20px; text-align: right;">
      <a href="export_inventory.php?search=<?php echo urlencode($search); ?>&category=<?php echo $category; ?>" class="button" style="background-color: #28a745;">
        Exportar a Excel
      </a>
    </div>
    <?php endif; ?>
  </main>

  <?php include '../../footer.php'; ?>

</body>
</html>