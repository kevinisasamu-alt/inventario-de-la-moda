<?php
include 'conexion/conexion.php';
$conexion = conexion();

if (isset($_GET['categoria_principal'])) {
    $categoria_principal = $_GET['categoria_principal'];
    
    // Mapear categorías principales a IDs de subcategorías específicos
    $subcategorias_ids = [];
    switch($categoria_principal) {
        case 'Prendas':
            $subcategorias_ids = [1, 2, 3, 4]; // IDs 1,2,3,4 para Prendas
            break;
        case 'Accesorios':
            $subcategorias_ids = [5, 6, 7]; // IDs 5,6,7 para Accesorios
            break;
        case 'Calzado':
            $subcategorias_ids = [8, 9, 10]; // IDs 8,9,10 para Calzado
            break;
        default:
            // Si no es una categoría válida, devolver array vacío
            header('Content-Type: application/json');
            echo json_encode([]);
            exit;
    }

    // Construir consulta SQL con los IDs específicos
    $ids_string = implode(',', $subcategorias_ids);
    $result = mysqli_query($conexion, "SELECT id_categoriaproducto, nombre FROM categoriaproducto WHERE id_categoriaproducto IN ($ids_string) ORDER BY id_categoriaproducto");

    $subcategorias = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $subcategorias[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($subcategorias);
} else {
    // Si no se proporciona categoría principal, devolver array vacío
    header('Content-Type: application/json');
    echo json_encode([]);
}
?>
