<?php
include 'conexion/conexion.php';

echo "<h3>Checking database tables for valid IDs:</h3>";

// Check categoriaedad table
echo "<h4>categoriaedad table:</h4>";
$result = mysqli_query($conexion, "SELECT * FROM categoriaedad LIMIT 5");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "ID: " . $row['id_categoriaedad'] . " - Nombre: " . $row['nombre'] . "<br>";
    }
} else {
    echo "Error: " . mysqli_error($conexion) . "<br>";
}

// Check estilo table
echo "<h4>estilo table:</h4>";
$result = mysqli_query($conexion, "SELECT * FROM estilo LIMIT 5");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "ID: " . $row['id_estilo'] . " - Nombre: " . $row['nombre'] . "<br>";
    }
} else {
    echo "Error: " . mysqli_error($conexion) . "<br>";
}

// Check tallas table
echo "<h4>tallas table:</h4>";
$result = mysqli_query($conexion, "SELECT * FROM tallas LIMIT 5");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "ID: " . $row['id_tallas'] . " - Nombre: " . $row['nombre'] . "<br>";
    }
} else {
    echo "Error: " . mysqli_error($conexion) . "<br>";
}

mysqli_close($conexion);
?>
