<?php
// Habilitar reporte de errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Configurar cabeceras para JSON
header('Content-Type: application/json');

// Incluir archivos necesarios
require_once '../conexion/conexion.php';
require_once '../proteger.php';

// Verificar si es una solicitud POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conexion = conexion();
    
    // Obtener y validar los datos del formulario
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
    $cantidad = isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 0;
    $valor_de_compra = isset($_POST['valor_de_compra']) ? floatval($_POST['valor_de_compra']) : 0;
    $valor_de_venta = isset($_POST['valor_de_venta']) ? floatval($_POST['valor_de_venta']) : 0;
    $id_categoriaproducto = isset($_POST['id_categoriaproducto']) ? intval($_POST['id_categoriaproducto']) : null;
    
    // Depuración: Registrar los datos recibidos
    error_log("Datos recibidos: " . print_r($_POST, true));
    
    // Validaciones básicas
    $errores = [];
    
    if (empty($nombre)) {
        $errores[] = 'El nombre del producto es obligatorio';
    }
    
    if (empty($descripcion)) {
        $errores[] = 'La descripción del producto es obligatoria';
    }
    
    if ($cantidad < 0) {
        $errores[] = 'La cantidad no puede ser negativa';
    }
    
    if ($valor_de_compra < 0) {
        $errores[] = 'El valor de compra no puede ser negativo';
    }
    if ($valor_de_venta < 0) {
        $errores[] = 'El valor de venta no puede ser negativo';
    }
    
    if ($id_categoriaproducto <= 0) {
        $errores[] = 'Debe seleccionar una categoría válida';
    }
    
    // Si hay errores, devolverlos
    if (!empty($errores)) {
        http_response_code(400); // Bad Request
        echo json_encode([
            'success' => false, 
            'message' => 'Error de validación',
            'errors' => $errores,
            'debug' => ['post_data' => $_POST]
        ], JSON_PRETTY_PRINT);
        exit;
    }
    
    // Iniciar transacción
    mysqli_begin_transaction($conexion);
    
    try {
        // Actualizar el producto
        $query = "UPDATE productos SET 
                  nombre = ?, 
                  descripcion = ?, 
                  cantidad = ?, 
                  valor_de_compra = ?,
                  valor_de_venta = ?,
                  id_categoriaproducto = ?
                  WHERE id_producto = ?";
                  
        $stmt = mysqli_prepare($conexion, $query);
        
        if (!$stmt) {
            throw new Exception('Error al preparar la consulta: ' . mysqli_error($conexion));
        }
        
        mysqli_stmt_bind_param($stmt, 'ssidddi', 
            $nombre,
            $descripcion,
            $cantidad,
            $valor_de_compra,
            $valor_de_venta,
            $id_categoriaproducto,
            $id
        );
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception('Error al ejecutar la consulta: ' . mysqli_stmt_error($stmt));
        }
        
        // Verificar si se actualizó alguna fila
        if (mysqli_affected_rows($conexion) === 0) {
            throw new Exception('No se encontró el producto con ID: ' . $id);
        }
        
        // Si todo salió bien, hacer commit
        mysqli_commit($conexion);
        
        echo json_encode([
            'success' => true,
            'message' => 'Producto actualizado exitosamente',
            'id' => $id,
            'debug' => [
                'affected_rows' => mysqli_affected_rows($conexion),
                'query' => $query,
                'params' => [
                    'nombre' => $nombre,
                    'descripcion' => $descripcion,
                    'cantidad' => $cantidad,
                    'valor_de_compra' => $valor_de_compra,
                'valor_de_venta' => $valor_de_venta,
                    'id_categoriaproducto' => $id_categoriaproducto,
                    'id' => $id
                ]
            ]
        ], JSON_PRETTY_PRINT);
        
    } catch (Exception $e) {
        // Si hay algún error, hacer rollback
        mysqli_rollback($conexion);
        
        $errorDetails = [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
            'mysql_error' => isset($conexion) ? mysqli_error($conexion) : null,
            'post_data' => $_POST
        ];
        
        error_log("Error en actualizarProducto.php: " . print_r($errorDetails, true));
        
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error al actualizar el producto: ' . $e->getMessage(),
            'debug' => $errorDetails
        ], JSON_PRETTY_PRINT);
    } finally {
        if (isset($stmt)) {
            mysqli_stmt_close($stmt);
        }
        mysqli_close($conexion);
    }
    
} else {
    // Método no permitido
    http_response_code(405);
    echo json_encode([
        'success' => false, 
        'message' => 'Método no permitido. Se requiere una solicitud POST.'
    ]);
}
?>
