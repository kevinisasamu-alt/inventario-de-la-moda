<?php
require_once '../includes/config.php';
require_once '../includes/auth_functions.php';
require_once '../includes/database.php';

// Iniciar sesión si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Registrar el intento de cierre de sesión
if (isset($_SESSION['usuario_id'])) {
    error_log("Usuario {$_SESSION['usuario_id']} cerrando sesión - IP: {$_SERVER['REMOTE_ADDR']}");
}

// Destruir completamente la sesión
$_SESSION = array();

// Borrar la cookie de sesión
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), 
        '', 
        time() - 42000,
        $params["path"], 
        $params["domain"],
        $params["secure"], 
        $params["httponly"]
    );
}

// Destruir la sesión
session_destroy();

// Redirigir al login con mensaje
$_SESSION['logout_message'] = "Has cerrado sesión correctamente";
header('Location: ../auth/login.php');
exit();