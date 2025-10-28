<?php
require_once 'includes/config.php';
?>

<footer>
  <p>Sistema de Inventario de Moda &copy; <?php echo date('Y'); ?></p>
  <p>Usuario: <?php echo htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Invitado'); ?> | 
     Rol: <?php echo htmlspecialchars($_SESSION['usuario_rol'] ?? 'No autenticado'); ?></p>
  <p>Versión 1.0.0</p>
</footer>