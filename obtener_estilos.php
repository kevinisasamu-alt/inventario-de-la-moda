<?php
include 'conexion/conexion.php';
$conexion = conexion();

if (isset($_GET['categoria_principal'])) {
    $categoria_principal = $_GET['categoria_principal'];
    
    // Mapear categorías principales a IDs de estilos específicos
    $estilos_ids = [];
    switch($categoria_principal) {
        case 'Prendas':
            $estilos_ids = [1, 2, 3, 4]; // IDs 1,2,3,4 para Prendas
            break;
        case 'Accesorios':
            $estilos_ids = [5, 6, 7]; // IDs 5,6,7 para Accesorios
            break;
        case 'Calzado':
            $estilos_ids = [8, 9, 10]; // IDs 8,9,10 para Calzado
            break;
        default:
            // Si no es una categoría válida, devolver array vacío
            header('Content-Type: application/json');
            echo json_encode([]);
            exit;
    }

    // Construir consulta SQL con los IDs específicos
    $ids_string = implode(',', $estilos_ids);
    $result = mysqli_query($conexion, "SELECT id_estilo, nombre FROM estilo WHERE id_estilo IN ($ids_string) ORDER BY id_estilo");

    $estilos = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $estilos[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($estilos);
} else {
    // Si no se proporciona categoría principal, devolver array vacío
    header('Content-Type: application/json');
    echo json_encode([]);
}
?>
