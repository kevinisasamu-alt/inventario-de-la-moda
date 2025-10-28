<?php
include 'conexion/conexion.php';
$conexion = conexion();

echo "<h2>Actualizando base de datos...</h2>";

// Primero, vamos a ver qué categorías existen actualmente
echo "<h3>Categorías actuales:</h3>";
$result = mysqli_query($conexion, "SELECT * FROM categoriaproducto");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "ID: " . $row['id_categoriaproducto'] . " - Nombre: " . $row['nombre'] . "<br>";
    }
} else {
    echo "Error al consultar categorías: " . mysqli_error($conexion) . "<br>";
}

// Limpiar categorías existentes (opcional - comentar si no quieres eliminar)
echo "<h3>Limpiando categorías existentes...</h3>";
$delete_result = mysqli_query($conexion, "DELETE FROM categoriaproducto");
if ($delete_result) {
    echo "Categorías eliminadas correctamente.<br>";
} else {
    echo "Error al eliminar categorías: " . mysqli_error($conexion) . "<br>";
}

// Insertar las nuevas categorías principales
echo "<h3>Insertando nuevas categorías...</h3>";

$categorias_principales = [
    ['nombre' => 'Accesorios'],
    ['nombre' => 'Prendas'],
    ['nombre' => 'Calzado']
];

foreach ($categorias_principales as $categoria) {
    $query = "INSERT INTO categoriaproducto (nombre) VALUES (?)";
    $stmt = mysqli_prepare($conexion, $query);
    mysqli_stmt_bind_param($stmt, "s", $categoria['nombre']);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "Categoría '" . $categoria['nombre'] . "' insertada correctamente.<br>";
    } else {
        echo "Error al insertar categoría '" . $categoria['nombre'] . "': " . mysqli_error($conexion) . "<br>";
    }
    mysqli_stmt_close($stmt);
}

// Insertar subcategorías
echo "<h3>Insertando subcategorías...</h3>";

$subcategorias = [
    ['nombre' => 'Collares y Dijes', 'categoria_padre' => 'Accesorios'],
    ['nombre' => 'Pulseras', 'categoria_padre' => 'Accesorios'],
    ['nombre' => 'Anillos', 'categoria_padre' => 'Accesorios'],
    ['nombre' => 'Camisas', 'categoria_padre' => 'Prendas'],
    ['nombre' => 'Camisetas', 'categoria_padre' => 'Prendas'],
    ['nombre' => 'Pantalones', 'categoria_padre' => 'Prendas'],
    ['nombre' => 'Blusas', 'categoria_padre' => 'Prendas'],
    ['nombre' => 'Zapatos', 'categoria_padre' => 'Calzado'],
    ['nombre' => 'Tenis', 'categoria_padre' => 'Calzado'],
    ['nombre' => 'Botas', 'categoria_padre' => 'Calzado'],
    ['nombre' => 'Sandalias', 'categoria_padre' => 'Calzado']
];

foreach ($subcategorias as $subcategoria) {
    // Obtener el ID de la categoría padre
    $query_padre = "SELECT id_categoriaproducto FROM categoriaproducto WHERE nombre = ?";
    $stmt_padre = mysqli_prepare($conexion, $query_padre);
    mysqli_stmt_bind_param($stmt_padre, "s", $subcategoria['categoria_padre']);
    mysqli_stmt_execute($stmt_padre);
    $result_padre = mysqli_stmt_get_result($stmt_padre);
    $row_padre = mysqli_fetch_assoc($result_padre);
    mysqli_stmt_close($stmt_padre);
    
    if ($row_padre) {
        $id_padre = $row_padre['id_categoriaproducto'];
        $query = "INSERT INTO categoriaproducto (nombre, categoria_padre) VALUES (?, ?)";
        $stmt = mysqli_prepare($conexion, $query);
        mysqli_stmt_bind_param($stmt, "si", $subcategoria['nombre'], $id_padre);
        
        if (mysqli_stmt_execute($stmt)) {
            echo "Subcategoría '" . $subcategoria['nombre'] . "' insertada correctamente.<br>";
        } else {
            echo "Error al insertar subcategoría '" . $subcategoria['nombre'] . "': " . mysqli_error($conexion) . "<br>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Error: No se encontró la categoría padre '" . $subcategoria['categoria_padre'] . "'<br>";
    }
}

echo "<h3>Actualización completada.</h3>";
echo "<a href='registroprod.php'>Volver al formulario de registro</a>";

mysqli_close($conexion);
?>
