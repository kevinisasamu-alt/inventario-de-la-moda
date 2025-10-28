<?php
require_once '../../includes/config.php';
require_once '../../includes/auth_functions.php';
require_once '../../includes/database.php';

// Solo usuarios autorizados pueden exportar
$auth->checkRoleAccess([ROLE_ADMIN, ROLE_DESPACHADOR]);

// Obtener parámetros de filtrado (los mismos que en view_inventory.php)
$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Consulta SQL con los mismos filtros
$sql = "SELECT i.id, i.nombre, i.descripcion, i.referencia, 
               i.cantidad, i.valor, (i.cantidad * i.valor) as valor_total,
               c.nombre as categoria
        FROM inventario i
        JOIN categoria c ON i.id_categoria = c.id
        WHERE 1=1";

$params = [];
$types = '';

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

$sql .= " ORDER BY i.nombre";

// Ejecutar consulta
$result = $db->executeQuery($sql, $params, $types);
$inventory = $result->fetch_all(MYSQLI_ASSOC);

// Configurar headers para descarga Excel
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="inventario_' . date('Y-m-d') . '.xls"');

// Crear contenido HTML/Excel
echo "<table border='1'>";
echo "<tr><th colspan='8' style='background:#2c3e50;color:white;'>Reporte de Inventario</th></tr>";
echo "<tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Referencia</th>
        <th>Categoría</th>
        <th>Cantidad</th>
        <th>Valor Unitario</th>
        <th>Valor Total</th>
      </tr>";

foreach ($inventory as $item) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($item['id']) . "</td>";
    echo "<td>" . htmlspecialchars($item['nombre']) . "</td>";
    echo "<td>" . htmlspecialchars($item['descripcion']) . "</td>";
    echo "<td>" . htmlspecialchars($item['referencia']) . "</td>";
    echo "<td>" . htmlspecialchars($item['categoria']) . "</td>";
    echo "<td>" . number_format($item['cantidad']) . "</td>";
    echo "<td>$" . number_format($item['valor'], 2) . "</td>";
    echo "<td>$" . number_format($item['valor_total'], 2) . "</td>";
    echo "</tr>";
}

echo "</table>";

// Detener la ejecución para que solo se descargue el Excel
exit();