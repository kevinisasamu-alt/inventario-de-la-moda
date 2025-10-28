<?php
// Habilitar reporte de errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 0); // Desactivar para evitar salida HTML

// Iniciar buffer de salida para capturar cualquier salida no deseada
ob_start();

// Iniciar la sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluir archivos necesarios
require_once '../conexion/conexion.php';

// Limpiar cualquier salida previa
ob_clean();

// Configurar cabeceras para JSON
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Verificar si es una solicitud AJAX
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario'])) {
    ob_clean();
    $response = [
        'success' => false,
        'message' => 'No ha iniciado sesión.',
        'code' => 'not_logged_in'
    ];
    http_response_code(401); // Unauthorized
    echo json_encode($response);
    exit;
}

// Verificar si el usuario tiene permisos de administrador
// Nota: Si tu sistema no usa roles, puedes comentar esta sección
if (isset($_SESSION['rol']) && $_SESSION['rol'] !== 'Administrador' && $_SESSION['rol'] !== 'admin') {
    ob_clean();
    $response = [
        'success' => false,
        'message' => 'No tiene permisos de administrador para realizar esta acción.',
        'code' => 'insufficient_permissions',
        'debug' => [
            'usuario' => $_SESSION['usuario'] ?? null,
            'rol' => $_SESSION['rol'] ?? null
        ]
    ];
    
    http_response_code(403); // Forbidden
    echo json_encode($response);
    exit;
}

// Verificar si se proporcionó un ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    ob_clean();
    $response = [
        'success' => false,
        'message' => 'ID de producto no válido o no proporcionado.',
        'debug' => ['get_data' => $_GET]
    ];
    
    http_response_code(400); // Bad Request
    echo json_encode($response);
    exit;
}

$id = intval($_GET['id']);
$conexion = null;

try {
    // Establecer conexión
    $conexion = conexion();
    
    if (!$conexion) {
        throw new Exception('No se pudo conectar a la base de datos');
    }
    
    // Configurar el juego de caracteres
    $conexion->set_charset('utf8');
    
    // Iniciar transacción
    $conexion->begin_transaction();
    
    // Registrar la operación para depuración
    error_log("Iniciando eliminación del producto ID: " . $id);
    
    // 1. Verificar que el producto existe y obtener sus datos
    $query = "SELECT p.*, cp.nombre as categoria_nombre 
              FROM productos p 
              LEFT JOIN categoriaproducto cp ON p.id_categoriaproducto = cp.id_categoriaproducto 
              WHERE p.id_producto = ?
              LIMIT 1";
              
    $stmt = $conexion->prepare($query);
    
    if (!$stmt) {
        throw new Exception('Error al preparar la consulta: ' . $conexion->error);
    }
    
    $stmt->bind_param("i", $id);
    
    if (!$stmt->execute()) {
        throw new Exception('Error al ejecutar la consulta: ' . $stmt->error);
    }
    
    $result = $stmt->get_result();
    $producto = $result->fetch_assoc();
    
    if (!$producto) {
        throw new Exception('El producto no existe o ya ha sido eliminado.');
    }
    
    $nombreProducto = $producto['nombre'];
    
    // Registrar para depuración
    error_log("Producto encontrado: " . print_r($producto, true));
    
    // 2. Verificar si hay registros relacionados que impidan la eliminación
    // Nota: Comentado temporalmente para permitir eliminación directa
    // Si necesitas validar relaciones, descomenta este bloque
    /*
    $tablesToCheck = [
        'detalle_ventas' => 'id_producto',
        'inventario' => 'id_producto',
        'movimientos_inventario' => 'id_producto'
    ];
    
    $relatedRecords = [];
    
    foreach ($tablesToCheck as $table => $column) {
        // Verificar si la tabla existe primero
        $tableExists = $conexion->query("SHOW TABLES LIKE '$table'");
        if ($tableExists && $tableExists->num_rows > 0) {
            $checkQuery = "SELECT COUNT(*) as count FROM $table WHERE $column = ?";
            $checkStmt = $conexion->prepare($checkQuery);
            
            if ($checkStmt) {
                $checkStmt->bind_param("i", $id);
                if ($checkStmt->execute()) {
                    $checkResult = $checkStmt->get_result();
                    $count = $checkResult->fetch_assoc()['count'];
                    if ($count > 0) {
                        $relatedRecords[] = "$table ($count registros)";
                    }
                }
                $checkStmt->close();
            }
        }
    }
    
    if (!empty($relatedRecords)) {
        throw new Exception("No se puede eliminar el producto porque tiene registros relacionados en: " . 
                          implode(", ", $relatedRecords) . ". Primero elimine estos registros.");
    }
    */
    
    // 3. Eliminar el producto
    $query = "DELETE FROM productos WHERE id_producto = ?";
    $stmt = $conexion->prepare($query);
    
    if (!$stmt) {
        throw new Exception('Error al preparar la consulta de eliminación: ' . $conexion->error);
    }
    
    $stmt->bind_param("i", $id);
    
    if (!$stmt->execute()) {
        throw new Exception('Error al eliminar el producto: ' . $stmt->error);
    }
    
    // Verificar si se eliminó alguna fila
    $affectedRows = $stmt->affected_rows;
    if ($affectedRows === 0) {
        throw new Exception('No se encontró el producto con ID: ' . $id);
    }
    
    // Confirmar la transacción
    $conexion->commit();
    
    // Registrar éxito
    error_log("Producto eliminado exitosamente - ID: $id, Nombre: $nombreProducto");
    
    $response = [
        'success' => true,
        'message' => 'Producto eliminado correctamente.',
        'producto' => [
            'id' => $id,
            'nombre' => $nombreProducto,
            'categoria' => $producto['categoria_nombre'] ?? 'Sin categoría',
            'fecha_eliminacion' => date('Y-m-d H:i:s')
        ],
        'debug' => [
            'affected_rows' => $affectedRows,
            'id' => $id,
            'timestamp' => time()
        ]
    ];
    
    ob_clean();
    echo json_encode($response);
    
} catch (Exception $e) {
    // Revertir la transacción en caso de error
    if (isset($conexion)) {
        $conexion->rollback();
    }
    
    $errorMessage = $e->getMessage();
    $errorDetails = [
        'message' => $errorMessage,
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString(),
        'mysql_error' => isset($conexion) ? $conexion->error : null,
        'get_data' => $_GET,
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    // Registrar el error
    error_log("Error en eliminarProducto.php: " . print_r($errorDetails, true));
    
    // Determinar el código de estado HTTP apropiado
    $httpCode = 500; // Internal Server Error por defecto
    
    // Mensaje amigable para el usuario
    $userMessage = 'Error al eliminar el producto';
    
    // Si el error es porque no se encontró el producto, usar 404
    if (strpos($errorMessage, 'no existe') !== false || strpos($errorMessage, 'no se encontró') !== false) {
        $httpCode = 404;
        $userMessage = 'El producto que intenta eliminar no existe o ya ha sido eliminado.';
    }
    // Si el error es de permisos, usar 403
    elseif (strpos($errorMessage, 'permisos') !== false) {
        $httpCode = 403;
    }
    // Si el error es de validación, usar 400
    elseif (strpos($errorMessage, 'no válido') !== false) {
        $httpCode = 400;
    }
    
    $errorResponse = [
        'success' => false,
        'message' => $userMessage,
        'error' => $errorMessage,
        'code' => $httpCode
    ];
    
    // En producción, no mostrar detalles del error al usuario
    if (ini_get('display_errors') === '1') {
        $errorResponse['debug'] = $errorDetails;
    }
    
    ob_clean();
    http_response_code($httpCode);
    echo json_encode($errorResponse);
    
} finally {
    // Cerrar la conexión
    if (isset($stmt) && $stmt instanceof mysqli_stmt) {
        $stmt->close();
    }
    
    if (isset($conexion) && $conexion instanceof mysqli) {
        $conexion->close();
    }
}
exit;
