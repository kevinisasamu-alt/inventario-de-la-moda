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
if (!isset($data['id_despacho']) || !isset($data['estado'])) {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Faltan datos requeridos.'
    ]);
    exit;
}

$idDespacho = intval($data['id_despacho']);
$nuevoEstado = trim($data['estado']);

// Validar estado
$estadosValidos = ['Pendiente', 'En Camino', 'Entregado', 'Cancelado'];
if (!in_array($nuevoEstado, $estadosValidos)) {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Estado no válido.'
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
    // Actualizar el estado del despacho
    $query = "UPDATE despachos SET estado = ? WHERE id_despacho = ?";
    $stmt = $conexion->prepare($query);
    
    if (!$stmt) {
        throw new Exception('Error al preparar la consulta: ' . $conexion->error);
    }

    $stmt->bind_param("si", $nuevoEstado, $idDespacho);
    
    if (!$stmt->execute()) {
        throw new Exception('Error al actualizar el estado: ' . $stmt->error);
    }

    if ($stmt->affected_rows === 0) {
        throw new Exception('No se encontró el despacho o el estado ya era el mismo.');
    }

    // Si el estado es "Entregado", actualizar la fecha de entrega
    if ($nuevoEstado === 'Entregado') {
        $queryFecha = "UPDATE despachos SET fecha_entrega = CURDATE() WHERE id_despacho = ?";
        $stmtFecha = $conexion->prepare($queryFecha);
        
        if ($stmtFecha) {
            $stmtFecha->bind_param("i", $idDespacho);
            $stmtFecha->execute();
            $stmtFecha->close();
        }
    }

    $stmt->close();

    ob_clean();
    echo json_encode([
        'success' => true,
        'message' => 'Estado actualizado correctamente.',
        'nuevo_estado' => $nuevoEstado
    ]);

} catch (Exception $e) {
    error_log("Error en actualizar_estado_despacho.php: " . $e->getMessage());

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
