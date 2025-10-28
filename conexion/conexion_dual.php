<?php

function conexion_dual()
{
    // Conexión a la primera base de datos (inventario_de_la_moda)
    $conexion1 = mysqli_connect("localhost", "root", "", "inventario_de_la_moda") or die ("error al conectar la primera base de datos". mysqli_connect_error());
    
    // Conexión a la segunda base de datos (inventariodelamoda)
    $conexion2 = mysqli_connect("localhost", "root", "", "inventariodelamoda") or die ("error al conectar la segunda base de datos". mysqli_connect_error());
    
    return [
        'db1' => $conexion1,
        'db2' => $conexion2
    ];
}

// Función para mapear categorías entre las dos bases de datos
function mapear_categorias($id_categoria_original) {
    $categoria_map = [
        1 => 4, // Collares y Dijes -> Accesorios
        2 => 4, // Pulseras -> Accesorios
        3 => 4, // Anillos -> Accesorios
        4 => 1, // Camisas -> Ropa de Mujer
        5 => 1, // Camisetas -> Ropa de Mujer
        6 => 1, // Pantalones -> Ropa de Mujer
        7 => 1, // Blusas -> Ropa de Mujer
        8 => 3, // Zapatos -> Calzado
        9 => 3, // Tenis -> Calzado
        10 => 3, // Botas -> Calzado
        11 => 3  // Sandalias -> Calzado
    ];
    
    return isset($categoria_map[$id_categoria_original]) ? $categoria_map[$id_categoria_original] : 4;
}

// Función para sincronizar productos entre ambas bases de datos
function sincronizar_producto($datos_producto) {
    $conexiones = conexion_dual();
    $exito_db1 = false;
    $exito_db2 = false;
    $errores = [];

    // Insertar en la primera base de datos (inventario_de_la_moda)
    try {
        $query1 = "INSERT INTO productos (nombre, foto, descripcion, cantidad, valor_de_compra, valor_de_venta, id_categoriaproducto, id_categoriaedad, id_estilo, id_tallas) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt1 = mysqli_prepare($conexiones['db1'], $query1);
        mysqli_stmt_bind_param($stmt1, "sssiddiiss", 
            $datos_producto['nombre'], 
            $datos_producto['foto'], 
            $datos_producto['descripcion'], 
            $datos_producto['cantidad'], 
            $datos_producto['valor_de_compra'], 
            $datos_producto['valor_de_venta'], 
            $datos_producto['id_categoriaproducto'], 
            $datos_producto['id_categoriaedad'], 
            $datos_producto['id_estilo'], 
            $datos_producto['id_tallas']
        );

        if (mysqli_stmt_execute($stmt1)) {
            $exito_db1 = true;
        } else {
            $errores[] = "Error en inventario_de_la_moda: " . mysqli_error($conexiones['db1']);
        }
        mysqli_stmt_close($stmt1);
    } catch (Exception $e) {
        $errores[] = "Error en inventario_de_la_moda: " . $e->getMessage();
    }

    // Insertar en la segunda base de datos (inventariodelamoda)
    try {
        $id_usuario = 1; // Puedes obtener esto de la sesión
        $id_categoria = mapear_categorias($datos_producto['id_categoriaproducto']);
        $referencia = "REF" . uniqid();
        
        $query2 = "INSERT INTO inventario (nombre, descripcion, referencia, cantidad, valor, id_categoria, id_usuario) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt2 = mysqli_prepare($conexiones['db2'], $query2);
        
        mysqli_stmt_bind_param($stmt2, "sssiiii", 
            $datos_producto['nombre'], 
            $datos_producto['descripcion'], 
            $referencia, 
            $datos_producto['cantidad'], 
            $datos_producto['valor_de_venta'], 
            $id_categoria, 
            $id_usuario
        );

        if (mysqli_stmt_execute($stmt2)) {
            $exito_db2 = true;
        } else {
            $errores[] = "Error en inventariodelamoda: " . mysqli_error($conexiones['db2']);
        }
        mysqli_stmt_close($stmt2);
    } catch (Exception $e) {
        $errores[] = "Error en inventariodelamoda: " . $e->getMessage();
    }

    // Cerrar conexiones
    mysqli_close($conexiones['db1']);
    mysqli_close($conexiones['db2']);

    return [
        'exito_db1' => $exito_db1,
        'exito_db2' => $exito_db2,
        'errores' => $errores
    ];
}

?>
