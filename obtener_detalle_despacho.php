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

// Verificar que se proporcionó un ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'ID de despacho no válido.'
    ]);
    exit;
}

$idDespacho = intval($_GET['id']);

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
    // Obtener información del despacho
    $queryDespacho = "SELECT * FROM despachos WHERE id_despacho = ?";
    $stmtDespacho = $conexion->prepare($queryDespacho);
    
    if (!$stmtDespacho) {
        throw new Exception('Error al preparar la consulta: ' . $conexion->error);
    }

    $stmtDespacho->bind_param("i", $idDespacho);
    
    if (!$stmtDespacho->execute()) {
        throw new Exception('Error al ejecutar la consulta: ' . $stmtDespacho->error);
    }

    $resultDespacho = $stmtDespacho->get_result();
    $despacho = $resultDespacho->fetch_assoc();

    if (!$despacho) {
        throw new Exception('Despacho no encontrado.');
    }

    // Obtener productos del despacho
    $queryProductos = "SELECT * FROM despacho_detalle WHERE id_despacho = ?";
    $stmtProductos = $conexion->prepare($queryProductos);
    
    if (!$stmtProductos) {
        throw new Exception('Error al preparar la consulta de productos: ' . $conexion->error);
    }

    $stmtProductos->bind_param("i", $idDespacho);
    
    if (!$stmtProductos->execute()) {
        throw new Exception('Error al ejecutar la consulta de productos: ' . $stmtProductos->error);
    }

    $resultProductos = $stmtProductos->get_result();
    $productos = [];
    
    while ($row = $resultProductos->fetch_assoc()) {
        $productos[] = $row;
    }

    // Cerrar statements
    $stmtDespacho->close();
    $stmtProductos->close();

    ob_clean();
    echo json_encode([
        'success' => true,
        'despacho' => $despacho,
        'productos' => $productos
    ]);

} catch (Exception $e) {
    error_log("Error en obtener_detalle_despacho.php: " . $e->getMessage());

    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    // Cerrar conexión
    if (isset($conexion)) {
        $conexion->close();
    }
}
exit;
