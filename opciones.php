<?php
include 'proteger.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Otras opciones</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css" />

  <style>
    body {
      margin: 0;
      padding: 0;
      background-image: url('imagenes/imagen de inicio.jpeg');
      background-size: cover;
      background-position: center;
      height: 100vh;
    }

    .wrapper {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .formulario-humo {
      background-color: rgba(240, 240, 240, 0.9);
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .menu-btn {
      position: fixed;
      top: 20px;
      left: 20px;
      z-index: 9999;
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
  </style>
</head>
<body>

 <?php include 'menu.php'; ?>



      </div>
      <!-- Botón para abrir el sidebar -->
  <button class="opciones-btn" onclick="w3_open()"></button>

  <!-- Sidebar -->
  <div class="w3-sidebar w3-bar-block w3-card w3-animate-left" style="display:none; width:250px;" id="mySidebar">
    <button class="w3-bar-item w3-button" onclick="w3_close()">Cerrar ×</button>
    <a href="index.php" class="w3-bar-item w3-button">productos</a>
    <a href="#" class="w3-bar-item w3-button">usuarios</a>
    <a href="#" class="w3-bar-item w3-button">Prendas</a>
    <a href="#" class="w3-bar-item w3-button"></a>