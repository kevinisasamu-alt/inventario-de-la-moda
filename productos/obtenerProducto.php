<?php
// Habilitar reporte de errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Configurar cabeceras para JSON
header('Content-Type: application/json');

// Incluir archivos necesarios
require_once '../conexion/conexion.php';
require_once '../proteger.php';

// Verificar si se proporcionó un ID de producto
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'message' => 'ID de producto no válido']);
    exit;
}

$idProducto = intval($_GET['id']);

try {
    // Establecer conexión a la base de datos
    $conexion = conexion();
    
    if (!$conexion) {
        throw new Exception('No se pudo conectar a la base de datos');
    }

    // Consulta para obtener los datos del producto
    $query = "SELECT p.id_producto, p.nombre, p.descripcion, p.cantidad, p.valor_de_compra, p.valor_de_venta, p.id_categoriaproducto, 
                     cp.nombre as categoria_nombre 
              FROM productos p 
              LEFT JOIN categoriaproducto cp ON p.id_categoriaproducto = cp.id_categoriaproducto 
              WHERE p.id_producto = ?";

    $stmt = mysqli_prepare($conexion, $query);
    
    if (!$stmt) {
        throw new Exception('Error al preparar la consulta: ' . mysqli_error($conexion));
    }
    
    mysqli_stmt_bind_param($stmt, 'i', $idProducto);
    
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Error al ejecutar la consulta: ' . mysqli_stmt_error($stmt));
    }
    
    $result = mysqli_stmt_get_result($stmt);
    
    if (!$result) {
        throw new Exception('Error al obtener el resultado: ' . mysqli_error($conexion));
    }
    
    if ($producto = mysqli_fetch_assoc($result)) {
        // Depuración: Mostrar los datos obtenidos
        error_log("Datos del producto: " . print_r($producto, true));
        
        // Formatear los datos según sea necesario
        $producto['valor_de_venta'] = isset($producto['valor_de_venta']) ? floatval($producto['valor_de_venta']) : 0;
        $producto['valor_de_compra'] = isset($producto['valor_de_compra']) ? floatval($producto['valor_de_compra']) : 0;
        $producto['cantidad'] = isset($producto['cantidad']) ? intval($producto['cantidad']) : 0;
        
        echo json_encode([
            'success' => true,
            'producto' => $producto,
            'debug' => ['query' => $query, 'id' => $idProducto, 'row_count' => mysqli_num_rows($result)]
        ], JSON_PRETTY_PRINT);
    } else {
        http_response_code(404); // Not Found
        echo json_encode([
            'success' => false,
            'message' => 'Producto no encontrado con ID: ' . $idProducto
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    $errorDetails = [
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString()
    ];
    error_log("Error en obtenerProducto.php: " . print_r($errorDetails, true));
    
    echo json_encode([
        'success' => false,
        'message' => 'Error en el servidor: ' . $e->getMessage(),
        'debug' => $errorDetails
    ], JSON_PRETTY_PRINT);
} finally {
    // Cerrar la conexión y liberar recursos
    if (isset($stmt)) {
        mysqli_stmt_close($stmt);
    }
    if (isset($conexion)) {
        mysqli_close($conexion);
    }
}
?>
