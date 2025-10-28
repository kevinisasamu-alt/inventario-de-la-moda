<?php
// Configuración básica del sistema
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'inventariodelamoda');
define('DB_USER', 'root');
define('DB_PASS', '');

// Niveles de acceso
define('ROLE_ADMIN', 1);
define('ROLE_DESPACHADOR', 2);
define('ROLE_RECEPTOR', 3);

// Configuración de sesión
session_start();

// URLs base
define('BASE_URL', 'http://localhost/inventario_moda');
define('LOGIN_URL', BASE_URL . '/auth/login.php');
define('DASHBOARD_URL', BASE_URL . '/welcome.php');

// Otras configuraciones
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_TIME', 300); // 5 minutos en segundos
?>