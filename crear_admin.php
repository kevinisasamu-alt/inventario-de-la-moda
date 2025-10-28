<?php
require 'conexion/conexion.php';
$conexion = conexion();

// Verificar si el usuario 'admin' ya existe
$login = 'admin';
$query = "SELECT COUNT(*) as total FROM inicio_usuario WHERE login = ?";
$stmt = mysqli_prepare($conexion, $query);
mysqli_stmt_bind_param($stmt, "s", $login);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $total);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if ($total == 0) {
    $nombre = "Administrador General";
    $email = "admin@example.com";
    $id_ciudad = 1;
    $telefono = "0000000000";
    $rol = "admin";
    $clave_plana = "admin123";
    $clave_hash = password_hash($clave_plana, PASSWORD_DEFAULT);
    $fecha = date("Y-m-d H:i:s");

    $insert = "INSERT INTO inicio_usuario (nombreApellido, email, id_ciudad, telefono, rol, login, clave, fechaCreacion, fechaModificacion)
               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexion, $insert);
    mysqli_stmt_bind_param($stmt, "ssissssss", $nombre, $email, $id_ciudad, $telefono, $rol, $login, $clave_hash, $fecha, $fecha);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    echo "✅ Usuario administrador creado correctamente.";
} else {
    echo "ℹ️ El usuario administrador ya existe.";
}
?>
