<?php
// registro.php
session_start(); // Iniciar la sesión

// Ejemplo: establecer esta variable cuando el usuario se loguea correctamente
// $_SESSION['usuario'] = 'nombre_usuario';
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registro con Sidebar</title>

  <!-- W3CSS para sidebar -->
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css" />

  <style>
    body {
      margin: 0;
      padding: 0;
      background-image: url('imagenes/imagen\ de\ inicio.jpeg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
    }

    .formulario {
      background-color: rgba(255, 250, 240, 0.9);
      color: #333;
      font-weight: bold;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      width: 300px;
      position: absolute;
      top: 60px;
      right: 40px;
    }

    .formulario input[type="text"],
    .formulario input[type="password"],
    .formulario input[type="submit"] {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      font-weight: bold;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .menu-btn {
      position: fixed;
      top: 20px;
      left: 20px;
      z-index: 1000;
      font-size: 24px;
      background: transparent;
      color: white;
      border: none;
      cursor: pointer;
    }

    #mySidebar {
      background-color: rgba(0, 0, 0, 0.8);
      color: #fffaf0;
    }

    #mySidebar a,
    #mySidebar button {
      background-color: transparent !important;
      color: #fffaf0 !important;
    }

    #mySidebar a:hover,
    #mySidebar button:hover {
      background-color: rgba(255, 255, 255, 0.1) !important;
    }
  </style>
</head>

<body>

  <!-- Botón para abrir el sidebar -->
  <button class="menu-btn" onclick="w3_open()">☰</button>

  <!-- Sidebar -->
  <div class="w3-sidebar w3-bar-block w3-card w3-animate-left" style="display:none; width:250px;" id="mySidebar">
    <button class="w3-bar-item w3-button" onclick="w3_close()">Cerrar ×</button>
    <a href="index.php" class="w3-bar-item w3-button">Inicio</a>
    <a href="#" class="w3-bar-item w3-button">Accesorios</a>
    <a href="#" class="w3-bar-item w3-button">Prendas</a>
    <a href="#" class="w3-bar-item w3-button">Calzado</a>

    <?php if (isset($_SESSION['usuario'])): ?>
      <a href="registroprod.php" class="w3-bar-item w3-button">Productos</a>
    <?php endif; ?>

  </div>

  <!-- Formulario de registro -->
  <div class="formulario">
    <h2>Formulario de Registro</h2>
    <form method="post" action="procesar_registro.php">
      <label for="usuario">Usuario:</label><br>
      <input type="text" id="usuario" name="usuario" required><br>
      <label for="clave">Contraseña:</label><br>
      <input type="password" id="clave" name="clave" required><br>
      <input type="submit" value="Registrarse">
    </form>
  </div>

  <!-- Script para sidebar -->
  <script>
    function w3_open() {
      document.getElementById("mySidebar").style.display = "block";
      document.querySelector(".menu-btn").style.display = "none";
    }

    function w3_close() {
      document.getElementById("mySidebar").style.display = "none";
      document.querySelector(".menu-btn").style.display = "block";
    }
  </script>

</body>

</html>