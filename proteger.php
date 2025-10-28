<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    // No hay sesión activa, redirigir al login
    header("Location: index.php"); // Cambia 'login.php' por tu archivo de inicio de sesión
    exit();
}
?>
