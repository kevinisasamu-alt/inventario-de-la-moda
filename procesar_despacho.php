<?php
// Habilitar reporte de errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Iniciar buffer de salida
ob_start();

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluir archivos necesarios
require_once 'conexion/conexion.php';

// Limpiar buffer
ob_clean();

// Configurar cabeceras para JSON
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');

// Verificar sesión
if (!isset($_SESSION['usuario'])) {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'No ha iniciado sesión.'
    ]);
    exit;
}

// Verificar método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido.'
    ]);
    exit;
}

// Obtener datos del POST
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Datos inválidos.'
    ]);
    exit;
}

// Validar datos requeridos
if (!isset($data['productos']) || !isset($data['direccion']) || empty($data['productos'])) {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Faltan datos requeridos.'
    ]);
    exit;
}

$productos = $data['productos'];
$direccion = trim($data['direccion']);
$observaciones = isset($data['observaciones']) ? trim($data['observaciones']) : '';
$usuario = $_SESSION['usuario'];

// Validar dirección
if (empty($direccion)) {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'La dirección de entrega es obligatoria.'
    ]);
    exit;
}

// Conectar a la base de datos
$conexion = conexion();
if (!$conexion) {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Error al conectar a la base de datos.'
    ]);
    exit;
}

try {
    // Iniciar transacción
    $conexion->begin_transaction();

    // Calcular totales
    $totalProductos = count($productos);
    $totalUnidades = 0;
    $valorTotal = 0;

    foreach ($productos as $producto) {
        $totalUnidades += $producto['cantidad'];
        $valorTotal += $producto['precio'] * $producto['cantidad'];
    }

    // Insertar despacho principal
    $queryDespacho = "INSERT INTO despachos (direccion_entrega, observaciones, total_productos, total_unidades, valor_total, usuario) 
                      VALUES (?, ?, ?, ?, ?, ?)";
    $stmtDespacho = $conexion->prepare($queryDespacho);
    
    if (!$stmtDespacho) {
        throw new Exception('Error al preparar la consulta de despacho: ' . $conexion->error);
    }

    $stmtDespacho->bind_param("ssiids", $direccion, $observaciones, $totalProductos, $totalUnidades, $valorTotal, $usuario);
    
    if (!$stmtDespacho->execute()) {
        throw new Exception('Error al insertar el despacho: ' . $stmtDespacho->error);
    }

    $idDespacho = $conexion->insert_id;

    // Insertar detalles del despacho
    $queryDetalle = "INSERT INTO despacho_detalle (id_despacho, id_producto, nombre_producto, cantidad, precio_unitario, subtotal) 
                     VALUES (?, ?, ?, ?, ?, ?)";
    $stmtDetalle = $conexion->prepare($queryDetalle);

    if (!$stmtDetalle) {
        throw new Exception('Error al preparar la consulta de detalle: ' . $conexion->error);
    }

    foreach ($productos as $producto) {
        $subtotal = $producto['precio'] * $producto['cantidad'];
        $stmtDetalle->bind_param("iisidd", 
            $idDespacho, 
            $producto['id'], 
            $producto['nombre'], 
            $producto['cantidad'], 
            $producto['precio'], 
            $subtotal
        );

        if (!$stmtDetalle->execute()) {
            throw new Exception('Error al insertar detalle del producto: ' . $stmtDetalle->error);
        }

        // Actualizar el stock del producto
        $queryUpdateStock = "UPDATE productos SET cantidad = cantidad - ? WHERE id_producto = ?";
        $stmtUpdateStock = $conexion->prepare($queryUpdateStock);
        
        if (!$stmtUpdateStock) {
            throw new Exception('Error al preparar actualización de stock: ' . $conexion->error);
        }

        $stmtUpdateStock->bind_param("ii", $producto['cantidad'], $producto['id']);
        
        if (!$stmtUpdateStock->execute()) {
            throw new Exception('Error al actualizar el stock: ' . $stmtUpdateStock->error);
        }

        $stmtUpdateStock->close();
    }

    // Confirmar transacción
    $conexion->commit();

    // Cerrar statements
    $stmtDespacho->close();
    $stmtDetalle->close();

    ob_clean();
    echo json_encode([
        'success' => true,
        'message' => 'Despacho registrado exitosamente.',
        'id_despacho' => $idDespacho,
        'data' => [
            'total_productos' => $totalProductos,
            'total_unidades' => $totalUnidades,
            'valor_total' => $valorTotal,
            'direccion' => $direccion
        ]
    ]);

} catch (Exception $e) {
    // Revertir transacción en caso de error
    if (isset($conexion)) {
        $conexion->rollback();
    }

    error_log("Error en procesar_despacho.php: " . $e->getMessage());

    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Error al procesar el despacho: ' . $e->getMessage()
    ]);
} finally {
    // Cerrar conexión
    if (isset($conexion)) {
        $conexion->close();
    }
}
exit;
