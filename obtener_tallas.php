<?php
include 'conexion/conexion.php';
$conexion = conexion();

if (isset($_GET['id_categoriaproducto'])) {
    $id_categoriaproducto = intval($_GET['id_categoriaproducto']);

    $result = mysqli_query($conexion, "SELECT id_tallas, nombre FROM tallas WHERE id_categoriaproducto = $id_categoriaproducto");

    $tallas = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $tallas[] = $row;
    }

    header('Content-Type: application/json');
    echo json_encode($tallas);
} else {
    // Si no se proporciona subcategoría, devolver array vacío
    header('Content-Type: application/json');
    echo json_encode([]);
}
?>
