<?php
session_start(); // Asegúrate de iniciar la sesión
include 'conexion/conexion.php';
$conexion = conexion();

// Obtener datos del formulario
$login = $_POST['usuario'] ?? '';
$clave = $_POST['clave'] ?? '';

if ($login && $clave) {
    // Buscar usuario por login
    $stmt = $conexion->prepare("SELECT id, nombreApellido, rol, login, clave FROM inicio_usuario WHERE login = ?");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc(); // Devuelve array o null

    if ($usuario && password_verify($clave, $usuario['clave'])) {
        // Contraseña válida
        $_SESSION['usuario'] = $usuario['login'];
        $_SESSION['nombre'] = $usuario['nombreApellido'];
        $_SESSION['rol'] = $usuario['rol'];

        // Redirigir al inicio
        header("Location: index.php");
        exit();
    } else {
        // Usuario o clave incorrectos
        echo "<p style='color: red; font-weight: bold;'>Usuario o contraseña incorrectos.</p>";
        echo "<p><a href='index.php'>Volver al formulario</a></p>";
    }
} else {
    echo "<p style='color: red;'>Por favor, complete todos los campos.</p>";
    echo "<p><a href='index.php'>Volver al formulario</a></p>";
}
?>
