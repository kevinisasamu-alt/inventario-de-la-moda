<?php
require_once '../../includes/config.php';
require_once '../../includes/auth_functions.php';
require_once '../../includes/database.php';

// Solo usuarios autorizados pueden ver el historial
$auth->checkRoleAccess([ROLE_ADMIN, ROLE_DESPACHADOR]);

// Configuración de paginación
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 15;
$offset = ($page - 1) * $perPage;

// Filtros
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$productFilter = isset($_GET['product']) ? (int)$_GET['product'] : 0;
$dateFrom = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$dateTo = isset($_GET['date_to']) ? $_GET['date_to'] : '';

// Consulta base modificada (sin s.cantidad)
$sql = "SELECT s.id, s.fecha, s.Descripcion, 
               i.id as product_id, i.nombre as producto, i.referencia, i.cantidad as stock_actual,
               u.id as user_id, u.nombre as usuario
        FROM salidas s
        JOIN inventario i ON s.id_inventario = i.id
        JOIN usuarios u ON s.id_usuario = u.id
        WHERE 1=1";

$params = [];
$types = '';

// Aplicar filtros
if (!empty($search)) {
    $sql .= " AND (i.nombre LIKE ? OR i.referencia LIKE ? OR s.Descripcion LIKE ?)";
    $searchTerm = "%$search%";
    array_push($params, $searchTerm, $searchTerm, $searchTerm);
    $types .= 'sss';
}

if ($productFilter > 0) {
    $sql .= " AND s.id_inventario = ?";
    array_push($params, $productFilter);
    $types .= 'i';
}

if (!empty($dateFrom)) {
    $sql .= " AND s.fecha >= ?";
    array_push($params, $dateFrom);
    $types .= 's';
}

if (!empty($dateTo)) {
    $sql .= " AND s.fecha <= ?";
    array_push($params, $dateTo);
    $types .= 's';
}

// Consulta para contar total (optimizada)
$countSql = "SELECT COUNT(*) as total FROM salidas s WHERE 1=1";
$countParams = [];
$countTypes = '';

if (!empty($search)) {
    $countSql .= " AND EXISTS (
        SELECT 1 FROM inventario i 
        WHERE i.id = s.id_inventario 
        AND (i.nombre LIKE ? OR i.referencia LIKE ?)
    )";
    array_push($countParams, "%$search%", "%$search%");
    $countTypes .= 'ss';
}

if ($productFilter > 0) {
    $countSql .= " AND s.id_inventario = ?";
    array_push($countParams, $productFilter);
    $countTypes .= 'i';
}

if (!empty($dateFrom)) {
    $countSql .= " AND s.fecha >= ?";
    array_push($countParams, $dateFrom);
    $countTypes .= 's';
}

if (!empty($dateTo)) {
    $countSql .= " AND s.fecha <= ?";
    array_push($countParams, $dateTo);
    $countTypes .= 's';
}

$countResult = $db->executeQuery($countSql, $countParams, $countTypes);
$totalItems = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalItems / $perPage);

// Consulta principal con paginación
$sql .= " ORDER BY s.fecha DESC, s.id DESC LIMIT ? OFFSET ?";
array_push($params, $perPage, $offset);
$types .= 'ii';

$result = $db->executeQuery($sql, $params, $types);
$outputs = $result->fetch_all(MYSQLI_ASSOC);

// Obtener productos para el filtro
$products = [];
$productsResult = $db->executeQuery("SELECT id, nombre, referencia FROM inventario ORDER BY nombre");
while ($row = $productsResult->fetch_assoc()) {
    $products[$row['id']] = $row['nombre'] . " (" . $row['referencia'] . ")";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Historial de Salidas - Sistema de Inventario</title>
  <link rel="stylesheet" href="../../css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    .table-responsive {
      overflow-x: auto;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    th {
      background-color: #2c3e50;
      color: white;
    }
    tr:hover {
      background-color: #f5f5f5;
    }
    .pagination {
      display: flex;
      justify-content: center;
      margin-top: 20px;
      gap: 5px;
    }
    .page-link {
      padding: 8px 12px;
      border: 1px solid #ddd;
      border-radius: 4px;
      text-decoration: none;
    }
    .page-link.active {
      background-color: #3498db;
      color: white;
      border-color: #3498db;
    }
    .text-right {
      text-align: right;
    }
    .text-center {
      text-align: center;
    }
  </style>
</head>
<body>

  <?php include '../../menu.php'; ?>

  <main class="container main-content">
    <h1 class="page-title"><i class="fas fa-history"></i> Historial de Salidas</h1>
    
    <!-- Filtros -->
    <div class="card" style="margin-bottom: 20px;">
      <h2 style="padding: 15px; border-bottom: 1px solid #eee;"><i class="fas fa-filter"></i> Filtros</h2>
      <div style="padding: 15px;">
        <form method="GET" class="filter-form">
          <div style="display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 15px;">
            <div style="flex: 1; min-width: 200px;">
              <label for="search" style="display: block; margin-bottom: 5px; font-weight: 500;">Buscar</label>
              <input type="text" id="search" name="search" value="<?= htmlspecialchars($search) ?>" 
                     placeholder="Producto, referencia o descripción" style="width: 100%; padding: 8px;">
            </div>
            
            <div style="flex: 1; min-width: 200px;">
              <label for="product" style="display: block; margin-bottom: 5px; font-weight: 500;">Producto</label>
              <select id="product" name="product" style="width: 100%; padding: 8px;">
                <option value="0">Todos los productos</option>
                <?php foreach ($products as $id => $name): ?>
                  <option value="<?= $id ?>" <?= $productFilter == $id ? 'selected' : '' ?>>
                    <?= htmlspecialchars($name) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          
          <div style="display: flex; flex-wrap: wrap; gap: 15px;">
            <div style="flex: 1; min-width: 200px;">
              <label for="date_from" style="display: block; margin-bottom: 5px; font-weight: 500;">Desde</label>
              <input type="date" id="date_from" name="date_from" value="<?= htmlspecialchars($dateFrom) ?>" style="width: 100%; padding: 8px;">
            </div>
            
            <div style="flex: 1; min-width: 200px;">
              <label for="date_to" style="display: block; margin-bottom: 5px; font-weight: 500;">Hasta</label>
              <input type="date" id="date_to" name="date_to" value="<?= htmlspecialchars($dateTo) ?>" style="width: 100%; padding: 8px;">
            </div>
            
            <div style="flex: 1; min-width: 200px; display: flex; align-items: flex-end; gap: 10px;">
              <button type="submit" style="padding: 8px 15px; background-color: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer;">
                <i class="fas fa-search"></i> Aplicar Filtros
              </button>
              <a href="output_history.php" style="padding: 8px 15px; background-color: #6c757d; color: white; border: none; border-radius: 4px; text-decoration: none; text-align: center;">
                <i class="fas fa-times"></i> Limpiar
              </a>
            </div>
          </div>
        </form>
      </div>
    </div>
    
    <!-- Resultados -->
    <div class="card">
      <div style="padding: 15px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
        <h2>Registros de Salida</h2>
        <div style="display: flex; align-items: center; gap: 10px;">
          <span style="font-size: 0.9em; color: #666;">
            Mostrando <?= count($outputs) ?> de <?= $totalItems ?> registros
          </span>
          <?php if ($totalItems > 0): ?>
            <a href="export_outputs.php?<?= http_build_query($_GET) ?>" style="padding: 5px 10px; background-color: #28a745; color: white; border-radius: 4px; text-decoration: none; font-size: 0.9em;">
              <i class="fas fa-file-excel"></i> Exportar
            </a>
          <?php endif; ?>
        </div>
      </div>
      
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Fecha</th>
              <th>Producto</th>
              <th class="text-right">Stock Actual</th>
              <th>Descripción</th>
              <th>Registrado por</th>
              <?php if ($_SESSION['usuario_rol_id'] == ROLE_ADMIN): ?>
                <th class="text-center">Acciones</th>
              <?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($outputs)): ?>
              <tr>
                <td colspan="<?= $_SESSION['usuario_rol_id'] == ROLE_ADMIN ? 6 : 5 ?>" class="text-center" style="padding: 20px; color: #666;">
                  No se encontraron registros de salida
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($outputs as $output): ?>
                <tr>
                  <td><?= htmlspecialchars($output['fecha']) ?></td>
                  <td>
                    <a href="../inventory/view_inventory.php?search=<?= urlencode($output['producto']) ?>" style="color: #3498db; text-decoration: none;">
                      <?= htmlspecialchars($output['producto']) ?> (<?= htmlspecialchars($output['referencia']) ?>)
                    </a>
                  </td>
                  <td class="text-right"><?= number_format($output['stock_actual']) ?></td>
                  <td><?= htmlspecialchars($output['Descripcion']) ?></td>
                  <td><?= htmlspecialchars($output['usuario']) ?></td>
                  <?php if ($_SESSION['usuario_rol_id'] == ROLE_ADMIN): ?>
                    <td class="text-center">
                      <a href="delete_output.php?id=<?= $output['id'] ?>" 
                         style="color: #dc3545;"
                         onclick="return confirm('¿Eliminar este registro de salida?')">
                        <i class="fas fa-trash-alt"></i>
                      </a>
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
      <div class="pagination" style="padding: 15px; border-top: 1px solid #eee;">
        <?php if ($page > 1): ?>
          <a href="?<?= http_build_query(array_merge($_GET, ['page' => 1])) ?>" class="page-link">
            <i class="fas fa-angle-double-left"></i>
          </a>
          <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>" class="page-link">
            <i class="fas fa-angle-left"></i>
          </a>
        <?php endif; ?>
        
        <?php 
        $start = max(1, $page - 2);
        $end = min($totalPages, $page + 2);
        
        for ($i = $start; $i <= $end; $i++): ?>
          <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>" 
             class="page-link <?= $i == $page ? 'active' : '' ?>">
            <?= $i ?>
          </a>
        <?php endfor; ?>
        
        <?php if ($page < $totalPages): ?>
          <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>" class="page-link">
            <i class="fas fa-angle-right"></i>
          </a>
          <a href="?<?= http_build_query(array_merge($_GET, ['page' => $totalPages])) ?>" class="page-link">
            <i class="fas fa-angle-double-right"></i>
          </a>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
  </main>

  <?php include '../../footer.php'; ?>

  <script>
    // Validar fechas en los filtros
    document.querySelector('.filter-form').addEventListener('submit', function(e) {
      const dateFrom = document.getElementById('date_from').value;
      const dateTo = document.getElementById('date_to').value;
      
      if (dateFrom && dateTo && dateFrom > dateTo) {
        e.preventDefault();
        alert('La fecha "Desde" no puede ser mayor que la fecha "Hasta"');
        return false;
      }
    });
  </script>
</body>
</html>