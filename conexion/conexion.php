<?php
function conexion() {
    $ski = mysqli_connect("localhost", "root", "", "inventario_de_la_moda") or die ("Error al conectar la base de datos: " . mysqli_connect_error());
    return $ski;
}
?>
