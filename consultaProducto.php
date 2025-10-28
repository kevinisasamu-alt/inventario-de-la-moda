<?php
include 'conexion/conexion.php';

function consultaProductos() {
    $conexion = conexion();
    // Preparar la consulta
    $productos = $conexion->prepare("SELECT * FROM productos");
    $productos->execute();
    $resultado = $productos->get_result();
    // Crear un array para almacenar todos los productos
    $listaProductos = [];
    if ($resultado->num_rows > 0) {
        while ($producto = $resultado->fetch_assoc()) {
            $listaProductos[] = $producto;
        }
    }
    // Cerrar conexión
    $productos->close();
    $conexion->close();
    return $listaProductos;
}

function obtenerProductoPorId($id) {
    $conexion = conexion();
    // Preparar la consulta
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $producto = $resultado->fetch_assoc();
    // Cerrar conexión
    $stmt->close();
    $conexion->close();
    return $producto;
}


