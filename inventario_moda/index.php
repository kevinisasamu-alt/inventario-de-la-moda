<?php
require_once 'includes/config.php';
require_once 'includes/auth_functions.php';

// Redirigir usuarios logueados al dashboard
if ($auth->isLoggedIn()) {
    header('Location: welcome.php');
    exit();
}

// Redirigir al login (página principal para usuarios no autenticados)
header('Location: auth/login.php');
exit();
?>