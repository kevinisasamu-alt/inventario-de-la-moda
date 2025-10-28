<?php
require_once '../../includes/config.php';
require_once '../../includes/auth_functions.php';
require_once '../../includes/database.php';

// Solo administradores y despachadores pueden generar reportes
$auth->checkRoleAccess([ROLE_ADMIN, ROLE_DESPACHADOR]);

// Obtener parámetros del reporte
$reportType = isset($_GET['type']) ? $_GET['type'] : 'inventory';
$dateFrom = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$dateTo = isset($_GET['date_to']) ? $_GET['date_to'] : '';
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$format = isset($_GET['format']) ? $_GET['format'] : 'html';

// Obtener categorías para el filtro
$categories = [];
$result = $db->executeQuery("SELECT id, nombre FROM categoria ORDER BY nombre");
while ($row = $result->fetch_assoc()) {
    $categories[$row['id']] = $row['nombre'];
}

// Generar el reporte según el tipo
switch ($reportType) {
    case 'inventory':
        $reportData = generateInventoryReport($db, $categoryId);
        $reportTitle = "Reporte de Inventario";
        break;
    
    case 'outputs':
        $reportData = generateOutputsReport($db, $dateFrom, $dateTo);
        $reportTitle = "Reporte de Salidas";
        break;
    
    case 'low_stock':
        $reportData = generateLowStockReport($db, $categoryId);
        $reportTitle = "Reporte de Stock Bajo";
        break;
    
    default:
        $reportData = [];
        $reportTitle = "Reporte";
}

// Exportar a Excel si se solicita
if ($format === 'excel') {
    exportToExcel($reportData, $reportTitle);
    exit();
}

/**
 * Genera reporte de inventario
 */
function generateInventoryReport($db, $categoryId) {
    $sql = "SELECT i.id, i.nombre, i.referencia, i.cantidad, i.valor, 
                   (i.cantidad * i.valor) as valor_total, c.nombre as categoria
            FROM inventario i
            JOIN categoria c ON i.id_categoria = c.id
            WHERE 1=1";
    
    $params = [];
    $types = '';
    
    if ($categoryId > 0) {
        $sql .= " AND i.id_categoria = ?";
        $params[] = $categoryId;
        $types .= 'i';
    }
    
    $sql .= " ORDER BY i.nombre";
    
    $result = $db->executeQuery($sql, $params, $types);
    return $result->fetch_all(MYSQLI_ASSOC);
}

/**
 * Genera reporte de salidas
 */
function generateOutputsReport($db, $dateFrom, $dateTo) {
    $sql = "SELECT s.fecha, i.nombre as producto, i.referencia, 
                   s.Descripcion as motivo, u.nombre as usuario
            FROM salidas s
            JOIN inventario i ON s.id_inventario = i.id
            JOIN usuarios u ON s.id_usuario = u.id
            WHERE 1=1";
    
    $params = [];
    $types = '';
    
    if (!empty($dateFrom)) {
        $sql .= " AND s.fecha >= ?";
        $params[] = $dateFrom;
        $types .= 's';
    }
    
    if (!empty($dateTo)) {
        $sql .= " AND s.fecha <= ?";
        $params[] = $dateTo;
        $types .= 's';
    }
    
    $sql .= " ORDER BY s.fecha DESC";
    
    $result = $db->executeQuery($sql, $params, $types);
    return $result->fetch_all(MYSQLI_ASSOC);
}

/**
 * Genera reporte de stock bajo
 */
function generateLowStockReport($db, $categoryId) {
    $sql = "SELECT i.id, i.nombre, i.referencia, i.cantidad, 
                   c.nombre as categoria, i.valor
            FROM inventario i
            JOIN categoria c ON i.id_categoria = c.id
            WHERE i.cantidad < 5"; // Umbral de stock bajo
    
    $params = [];
    $types = '';
    
    if ($categoryId > 0) {
        $sql .= " AND i.id_categoria = ?";
        $params[] = $categoryId;
        $types .= 'i';
    }
    
    $sql .= " ORDER BY i.cantidad ASC";
    
    $result = $db->executeQuery($sql, $params, $types);
    return $result->fetch_all(MYSQLI_ASSOC);
}

/**
 * Exporta los datos a Excel
 */
function exportToExcel($data, $title) {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="reporte_' . date('Y-m-d') . '.xls"');
    
    echo "<table border='1'>";
    echo "<tr><th colspan='" . count($data[0] ?? 0) . "'>{$title}</th></tr>";
    
    // Encabezados
    if (!empty($data)) {
        echo "<tr>";
        foreach (array_keys($data[0]) as $header) {
            echo "<th>" . ucfirst(str_replace('_', ' ', $header)) . "</th>";
        }
        echo "</tr>";
        
        // Datos
        foreach ($data as $row) {
            echo "<tr>";
            foreach ($row as $cell) {
                echo "<td>{$cell}</td>";
            }
            echo "</tr>";
        }
    }
    
    echo "</table>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Generar Reportes - Sistema de Inventario</title>
  <link rel="stylesheet" href="../../css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    .report-container {
      display: flex;
      gap: 20px;
      margin-bottom: 30px;
    }
    .report-options {
      flex: 1;
      max-width: 300px;
    }
    .report-results {
      flex: 3;
    }
    .table-responsive {
      overflow-x: auto;
      margin-top: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      padding: 10px;
      border: 1px solid #ddd;
      text-align: left;
    }
    th {
      background-color: #2c3e50;
      color: white;
    }
    tr:nth-child(even) {
      background-color: #f2f2f2;
    }
    .text-right {
      text-align: right;
    }
    .export-btn {
      margin-top: 20px;
    }
  </style>
</head>
<body>

  <?php include '../../menu.php'; ?>

  <main class="container main-content">
    <h1 class="page-title"><i class="fas fa-file-alt"></i> Generar Reportes</h1>
    
    <div class="report-container">
      <!-- Panel de opciones -->
      <div class="card report-options">
        <h2><i class="fas fa-cog"></i> Opciones del Reporte</h2>
        <form method="GET" id="reportForm">
          <div class="form-group">
            <label for="type">Tipo de Reporte</label>
            <select id="type" name="type" class="form-control" onchange="updateFormFields()">
              <option value="inventory" <?= $reportType === 'inventory' ? 'selected' : '' ?>>Inventario Completo</option>
              <option value="outputs" <?= $reportType === 'outputs' ? 'selected' : '' ?>>Historial de Salidas</option>
              <option value="low_stock" <?= $reportType === 'low_stock' ? 'selected' : '' ?>>Stock Bajo</option>
            </select>
          </div>
          
          <div class="form-group" id="categoryField" style="<?= $reportType === 'outputs' ? 'display: none;' : '' ?>">
            <label for="category">Categoría</label>
            <select id="category" name="category" class="form-control">
              <option value="0">Todas las categorías</option>
              <?php foreach ($categories as $id => $name): ?>
                <option value="<?= $id ?>" <?= $categoryId == $id ? 'selected' : '' ?>>
                  <?= htmlspecialchars($name) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="form-group" id="dateFields" style="<?= $reportType !== 'outputs' ? 'display: none;' : '' ?>">
            <label for="date_from">Desde</label>
            <input type="date" id="date_from" name="date_from" value="<?= htmlspecialchars($dateFrom) ?>" class="form-control">
            
            <label for="date_to" style="margin-top: 10px;">Hasta</label>
            <input type="date" id="date_to" name="date_to" value="<?= htmlspecialchars($dateTo) ?>" class="form-control">
          </div>
          
          <div class="form-group">
            <label for="format">Formato</label>
            <select id="format" name="format" class="form-control">
              <option value="html">Ver en navegador</option>
              <option value="excel">Exportar a Excel</option>
            </select>
          </div>
          
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-play"></i> Generar Reporte
          </button>
        </form>
      </div>
      
      <!-- Resultados del reporte -->
      <div class="card report-results">
        <h2><i class="fas fa-chart-bar"></i> <?= htmlspecialchars($reportTitle) ?></h2>
        
        <?php if (!empty($reportData)): ?>
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <?php foreach (array_keys($reportData[0]) as $header): ?>
                    <th><?= ucfirst(str_replace('_', ' ', $header)) ?></th>
                  <?php endforeach; ?>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($reportData as $row): ?>
                  <tr>
                    <?php foreach ($row as $key => $value): ?>
                      <td class="<?= in_array($key, ['valor', 'valor_total']) ? 'text-right' : '' ?>">
                        <?= htmlspecialchars($key === 'valor' || $key === 'valor_total' ? number_format($value, 2) : $value) ?>
                      </td>
                    <?php endforeach; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          
          <div class="export-btn">
            <a href="?<?= http_build_query(array_merge($_GET, ['format' => 'excel'])) ?>" class="btn btn-success">
              <i class="fas fa-file-excel"></i> Exportar a Excel
            </a>
          </div>
        <?php else: ?>
          <p>No se encontraron datos para el reporte seleccionado.</p>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <?php include '../../footer.php'; ?>

  <script>
    // Mostrar/ocultar campos según el tipo de reporte
    function updateFormFields() {
      const reportType = document.getElementById('type').value;
      document.getElementById('categoryField').style.display = reportType === 'outputs' ? 'none' : 'block';
      document.getElementById('dateFields').style.display = reportType === 'outputs' ? 'block' : 'none';
    }
    
    // Validar fechas antes de enviar el formulario
    document.getElementById('reportForm').addEventListener('submit', function(e) {
      const reportType = document.getElementById('type').value;
      const dateFrom = document.getElementById('date_from').value;
      const dateTo = document.getElementById('date_to').value;
      
      if (reportType === 'outputs' && dateFrom && dateTo && dateFrom > dateTo) {
        e.preventDefault();
        alert('La fecha "Desde" no puede ser mayor que la fecha "Hasta"');
        return false;
      }
      
      return true;
    });
  </script>
</body>
</html>