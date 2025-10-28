<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF‑8">
  <meta name="viewport" content="width=device‑width, initial‑scale=1">
  <title>Formulario desplegable</title>
  <!-- W3CSS para sidebar -->
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #2c3e50 0%, #34495e 50%, #2c3e50 100%);
      min-height: 100vh;
      font-family: Arial, sans-serif;
      position: relative;
      overflow-x: hidden;
    }

    /* Overlay con imagen de fondo sutil */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: url('imagenes/imagen de inicio.jpeg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      opacity: 0.1;
      z-index: -1;
    }

    .contenedor-login {
      position: relative;
      margin: 30px;
    }

    /* Contenedor para el botón */
    .contenedor-boton {
      width: 100%;
      display: flex;
      justify-content: flex-end;
      margin-bottom: 10px;
    }

    /* Botón de iniciar sesión fijo en la esquina superior derecha */
    .abrir-btn {
      position: fixed;
      top: 20px;
      right: 20px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 25px;
      cursor: pointer;
      font-weight: 600;
      font-size: 14px;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
      transition: all 0.3s ease;
      z-index: 1000;
      z-index: 9999;
      /* Asegura que esté por encima del sidebar */
    }

    .abrir-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
      background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }

    .formulario-desplegable {
      position: fixed;
      top: 70px;
      right: 20px;
      display: none;
      background: linear-gradient(135deg, rgba(255, 250, 240, 0.98), rgba(255, 245, 235, 0.98));
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
      width: 350px;
      z-index: 9998;
      border: 2px solid rgba(52, 152, 219, 0.3);
      backdrop-filter: blur(10px);
    }

    .formulario-desplegable h3 {
      color: #2c3e50;
      margin-bottom: 25px;
      text-align: center;
      font-size: 1.3rem;
      font-weight: 700;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .formulario-desplegable label {
      color: #2c3e50;
      font-weight: 600;
      margin-bottom: 8px;
      display: block;
      font-size: 0.95rem;
    }

    .formulario-desplegable input[type="text"],
    .formulario-desplegable input[type="password"] {
      width: 100%;
      padding: 12px 15px;
      margin: 8px 0 15px 0;
      font-weight: 500;
      border: 2px solid rgba(52, 152, 219, 0.3);
      border-radius: 10px;
      font-size: 14px;
      transition: all 0.3s ease;
      box-sizing: border-box;
      background: rgba(255, 255, 255, 0.9);
      color: #2c3e50;
    }

    .formulario-desplegable input[type="text"]:focus,
    .formulario-desplegable input[type="password"]:focus {
      outline: none;
      border-color: #3498db;
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
      background: white;
      transform: translateY(-1px);
    }

    .formulario-desplegable input[type="submit"] {
      width: 100%;
      padding: 12px 25px;
      margin: 20px 0 5px 0;
      background: linear-gradient(135deg, #27ae60, #2ecc71);
      color: white;
      border: none;
      border-radius: 25px;
      font-weight: 600;
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 1px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(39, 174, 96, 0.4);
      color: white;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .formulario-desplegable input[type="submit"]:hover {
      background: linear-gradient(135deg, #2ecc71, #27ae60);
      transform: translateY(-2px);
      box-shadow: 0 4px 15px rgba(39, 174, 96, 0.4);
    }

    .formulario-desplegable label {
      color: #34495e;
      font-weight: 600;
      font-size: 14px;
      margin-bottom: 5px;
      display: block;
    }

    .cerrar-sesion {
      position: fixed;
      top: 20px;
      right: 20px;
      background: linear-gradient(135deg, #e74c3c, #c0392b);
      color: white;
      padding: 12px 20px;
      border-radius: 25px;
      text-decoration: none;
      font-weight: 600;
      font-size: 14px;
      box-shadow: 0 4px 15px rgba(231, 76, 60, 0.4);
      transition: all 0.3s ease;
      z-index: 9999;
    }

    .cerrar-sesion:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(231, 76, 60, 0.6);
      background: linear-gradient(135deg, #c0392b, #e74c3c);
    }

    /* Estilos para el formulario de bienvenida */
    .welcome-container {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
      transition: margin-left 0.3s ease;
    }

    /* Cuando el sidebar está abierto, no mover el contenido */
    body.sidebar-open .welcome-container {
      margin-left: 0 !important;
    }

    .welcome-form {
      background: linear-gradient(135deg, rgba(255, 250, 240, 0.95), rgba(255, 245, 235, 0.95));
      padding: 50px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      border: 2px solid rgba(52, 152, 219, 0.3);
      backdrop-filter: blur(15px);
      text-align: center;
      max-width: 500px;
      width: 100%;
      position: relative;
      overflow: hidden;
    }

    .welcome-form::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
      animation: shine 3s infinite;
      pointer-events: none;
    }

    .welcome-form h1 {
      color: #2c3e50;
      font-weight: 700;
      font-size: 2.5rem;
      margin-bottom: 15px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .welcome-subtitle {
      color: #34495e;
      font-size: 1.2rem;
      font-weight: 500;
      margin-bottom: 40px;
    }

    .options-container {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .option-btn {
      background: linear-gradient(135deg, #3498db, #2980b9);
      color: white;
      border: none;
      border-radius: 15px;
      padding: 25px 30px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
      text-align: left;
      position: relative;
      overflow: hidden;
    }

    .option-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(52, 152, 219, 0.6);
    }

    .option-btn i {
      font-size: 2rem;
      margin-bottom: 10px;
      display: block;
    }

    .option-btn span {
      font-size: 1.3rem;
      font-weight: 600;
      display: block;
      margin-bottom: 5px;
    }

    .option-btn small {
      font-size: 0.9rem;
      opacity: 0.9;
      display: block;
    }

    .inventory-btn {
      background: linear-gradient(135deg, #27ae60, #2ecc71);
      box-shadow: 0 6px 20px rgba(39, 174, 96, 0.4);
    }

    .inventory-btn:hover {
      box-shadow: 0 8px 25px rgba(39, 174, 96, 0.6);
    }

    .login-btn {
      background: linear-gradient(135deg, #667eea, #764ba2);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    .login-btn:hover {
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
    }

    /* Botón de volver */
    .back-btn {
      background: linear-gradient(135deg, #95a5a6, #7f8c8d);
      color: white;
      border: none;
      border-radius: 25px;
      padding: 10px 20px;
      margin-top: 15px;
      cursor: pointer;
      transition: all 0.3s ease;
      font-weight: 600;
      width: 100%;
    }

    .back-btn:hover {
      background: linear-gradient(135deg, #7f8c8d, #95a5a6);
      transform: translateY(-2px);
    }

    /* Estilos del Dashboard */
    .dashboard-container {
      padding: 80px 20px 20px 20px;
      min-height: 100vh;
      max-width: 1400px;
      margin: 0 auto;
    }

    .dashboard-content {
      background: rgba(255, 250, 240, 0.95);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      backdrop-filter: blur(15px);
      border: 1px solid rgba(255, 250, 240, 0.3);
      position: relative;
      overflow: hidden;
    }

    .dashboard-content::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(
        135deg,
        rgba(255, 250, 240, 0.9) 0%,
        rgba(255, 250, 240, 0.7) 25%,
        rgba(255, 250, 240, 0.8) 50%,
        rgba(255, 250, 240, 0.6) 75%,
        rgba(255, 250, 240, 0.9) 100%
      );
      pointer-events: none;
      z-index: -1;
      border-radius: 20px;
    }

    .dashboard-content::after {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(
        circle,
        rgba(255, 250, 240, 0.1) 0%,
        rgba(255, 250, 240, 0.05) 30%,
        transparent 70%
      );
      animation: fadeFloat 8s ease-in-out infinite;
      pointer-events: none;
      z-index: -1;
    }

    @keyframes fadeFloat {
      0%, 100% {
        transform: translate(-50%, -50%) rotate(0deg);
        opacity: 0.3;
      }
      50% {
        transform: translate(-45%, -45%) rotate(180deg);
        opacity: 0.1;
      }
    }

    .dashboard-header {
      text-align: center;
      margin-bottom: 50px;
      padding-bottom: 30px;
      border-bottom: 2px solid rgba(52, 152, 219, 0.2);
    }

    .dashboard-header h1 {
      color: #2c3e50;
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 10px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .dashboard-subtitle {
      color: #34495e;
      font-size: 1.2rem;
      font-weight: 500;
      margin: 0;
    }

    .dashboard-section {
      margin-bottom: 50px;
    }

    .dashboard-section h2 {
      color: #2c3e50;
      font-size: 1.8rem;
      font-weight: 600;
      margin-bottom: 25px;
      padding-left: 15px;
      border-left: 4px solid #3498db;
    }

    .dashboard-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .dashboard-card {
      background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
      border-radius: 15px;
      padding: 25px;
      text-decoration: none;
      color: inherit;
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(52, 152, 219, 0.1);
      display: flex;
      align-items: center;
      gap: 20px;
      position: relative;
      overflow: hidden;
    }

    .dashboard-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }

    .dashboard-card:hover::before {
      left: 100%;
    }

    .dashboard-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .card-icon {
      flex-shrink: 0;
      width: 60px;
      height: 60px;
      border-radius: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      color: white;
    }

    .card-content {
      flex-grow: 1;
    }

    .card-content h3, .card-content h4 {
      margin: 0 0 8px 0;
      font-weight: 600;
      color: #2c3e50;
    }

    .card-content h3 {
      font-size: 1.2rem;
    }

    .card-content h4 {
      font-size: 1.1rem;
    }

    .card-content p {
      margin: 0;
      color: #7f8c8d;
      font-size: 0.9rem;
    }

    .card-arrow {
      flex-shrink: 0;
      color: #bdc3c7;
      font-size: 1.2rem;
      transition: all 0.3s ease;
    }

    .dashboard-card:hover .card-arrow {
      color: #3498db;
      transform: translateX(5px);
    }

    /* Colores específicos para cada tipo de tarjeta */
    .dashboard-card.primary .card-icon {
      background: linear-gradient(135deg, #3498db, #2980b9);
    }

    .dashboard-card.secondary .card-icon {
      background: linear-gradient(135deg, #9b59b6, #8e44ad);
    }

    .dashboard-card.success .card-icon {
      background: linear-gradient(135deg, #27ae60, #229954);
    }

    .dashboard-card.info .card-icon {
      background: linear-gradient(135deg, #17a2b8, #138496);
    }

    .dashboard-card.warning .card-icon {
      background: linear-gradient(135deg, #f39c12, #e67e22);
    }

    .dashboard-card.accent1 .card-icon {
      background: linear-gradient(135deg, #e67e22, #d35400);
    }

    .dashboard-card.accent2 .card-icon {
      background: linear-gradient(135deg, #27ae60, #229954);
    }

    .dashboard-card.accent3 .card-icon {
      background: linear-gradient(135deg, #9b59b6, #8e44ad);
    }

    /* Grupos de categorías */
    .category-group {
      margin-bottom: 40px;
    }

    .category-group h3 {
      color: #34495e;
      font-size: 1.4rem;
      font-weight: 600;
      margin-bottom: 20px;
      padding-left: 10px;
    }

    /* Responsive para dispositivos móviles */
    @media (max-width: 768px) {
      .welcome-form {
        padding: 30px;
        margin: 10px;
      }

      .welcome-form h1 {
        font-size: 2rem;
      }

      .welcome-subtitle {
        font-size: 1rem;
      }

      .option-btn {
        padding: 20px;
      }

      .option-btn i {
        font-size: 1.5rem;
      }

      .option-btn span {
        font-size: 1.1rem;
      }

      .formulario-desplegable {
        top: 60px;
        right: 15px;
        left: 15px;
        width: auto;
        max-width: 350px;
      }

      .dashboard-container {
        padding: 80px 10px 20px 10px;
      }

      .dashboard-content {
        padding: 20px;
      }

      .dashboard-header h1 {
        font-size: 2rem;
      }

      .dashboard-grid {
        grid-template-columns: 1fr;
        gap: 15px;
      }

      .dashboard-card {
        padding: 20px;
        flex-direction: column;
        text-align: center;
        gap: 15px;
      }

      .card-icon {
        width: 50px;
        height: 50px;
        font-size: 1.3rem;
      }

      .card-arrow {
        display: none;
      }
    }
  </style>
</head>

<body>

  <?php include 'menu.php'; ?>

  <?php if (!isset($_SESSION['usuario'])): ?>
    <!-- Formulario de bienvenida centrado -->
    <div class="welcome-container">
      <div class="welcome-form">
        <h1><i class="fas fa-store"></i> Inventario de la Moda</h1>
        <p class="welcome-subtitle">¿Qué desea hacer?</p>

        <div class="options-container">
          <button class="option-btn inventory-btn" onclick="openInventory()">
            <i class="fas fa-boxes"></i>
            <span>Ver Productos</span>
            <small>Explorar productos disponibles</small>
          </button>

          <button class="option-btn login-btn" onclick="showLoginForm()">
            <i class="fas fa-sign-in-alt"></i>
            <span>Iniciar Sesión</span>
            <small>Acceder al sistema completo</small>
          </button>
        </div>
      </div>
    </div>

    <!-- Formulario de login (inicialmente oculto) -->
    <div id="formularioCaja" class="formulario-desplegable" style="display: none;">
      <h3><i class="fas fa-user-lock" style="margin-right: 10px;"></i>Iniciar Sesión</h3>
      <form method="post" action="procesar_registro.php">
        <label for="usuario">Usuario:</label>
        <input type="text" id="usuario" name="usuario" placeholder="Ingrese su usuario" required>

        <label for="clave">Contraseña:</label>
        <input type="password" id="clave" name="clave" placeholder="Ingrese su contraseña" required>

        <input type="submit" value="Iniciar Sesión">
      </form>
      <button class="back-btn" onclick="hideLoginForm()">
        <i class="fas fa-arrow-left"></i> Volver
      </button>
    </div>
  <?php else: ?>
    <!-- Botón de cerrar sesión fijo en la esquina superior derecha -->
    <a class="cerrar-sesion" href="cerrar_sesion.php">
      <i class="fas fa-sign-out-alt" style="margin-right: 8px;"></i>Cerrar sesión
    </a>

    <!-- Dashboard principal después del login -->
    <div class="dashboard-container">
      <div class="dashboard-content">
        <div class="dashboard-header">
          <h1><i class="fas fa-tachometer-alt"></i> Panel de Control</h1>
          <p class="dashboard-subtitle">Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre']); ?></p>
        </div>

        <!-- Gestión Principal -->
        <div class="dashboard-section">
          <h2><i class="fas fa-cogs"></i> Gestión Principal</h2>
          <div class="dashboard-grid">
            

            <a href="registrouser.php" class="dashboard-card secondary">
              <div class="card-icon">
                <i class="fas fa-user-plus"></i>
              </div>
              <div class="card-content">
                <h3>Gestión de Usuarios</h3>
                <p>Administrar usuarios del sistema</p>
              </div>
              <div class="card-arrow">
                <i class="fas fa-chevron-right"></i>
              </div>
            </a>

            <a href="despachos.php" class="dashboard-card danger">
              <div class="card-icon">
                <i class="bi bi-truck"></i>
              </div>
              <div class="card-content">
                <h3>Despachar Productos</h3>
                <p>Preparar productos para domicilio</p>
              </div>
              <div class="card-arrow">
                <i class="fas fa-chevron-right"></i>
              </div>
            </a>
          </div>
        </div>

        <!-- Administración -->
        <div class="dashboard-section">
          <h2><i class="fas fa-tools"></i> Administración</h2>
          <div class="dashboard-grid">
            <a href="registroprod.php" class="dashboard-card success">
              <div class="card-icon">
                <i class="fas fa-plus-circle"></i>
              </div>
              <div class="card-content">
                <h3>Registrar Productos</h3>
                <p>Añadir nuevos productos</p>
              </div>
              <div class="card-arrow">
                <i class="fas fa-chevron-right"></i>
              </div>
            </a>

            <a href="ver_productos.php" class="dashboard-card info">
              <div class="card-icon">
                <i class="fas fa-search"></i>
              </div>
              <div class="card-content">
                <h3>Consultar Inventario</h3>
                <p>Buscar y filtrar productos</p>
              </div>
              <div class="card-arrow">
                <i class="fas fa-chevron-right"></i>
              </div>
            </a>

            <a href="usuarios.php" class="dashboard-card warning">
              <div class="card-icon">
                <i class="fas fa-users"></i>
              </div>
              <div class="card-content">
                <h3>Gestionar Usuarios</h3>
                <p>Administrar permisos y roles</p>
              </div>
              <div class="card-arrow">
                <i class="fas fa-chevron-right"></i>
              </div>
            </a>
          </div>
        </div>

      </div>
    </div>
  <?php endif; ?>

  <script>
    // Función para mostrar el inventario (abrir sidebar)
    function openInventory() {
      w3_open();
      // Agregar clase al body para controlar el comportamiento del contenido
      document.body.classList.add('sidebar-open');
    }

    // Función para mostrar el formulario de login
    function showLoginForm() {
      document.querySelector('.welcome-container').style.display = 'none';
      document.getElementById('formularioCaja').style.display = 'block';
    }

    // Función para volver al formulario de bienvenida
    function hideLoginForm() {
      document.getElementById('formularioCaja').style.display = 'none';
      document.querySelector('.welcome-container').style.display = 'flex';
    }

    // Función legacy para compatibilidad
    function toggleFormulario() {
      var formulario = document.getElementById('formularioCaja');
      formulario.style.display = formulario.style.display === 'block' ? 'none' : 'block';
    }

    // Cerrar formulario al hacer clic fuera
    document.addEventListener('click', function(event) {
      var formulario = document.getElementById('formularioCaja');
      var boton = document.querySelector('.abrir-btn');

      if (formulario && formulario.style.display === 'block') {
        if (!formulario.contains(event.target) && !boton.contains(event.target)) {
          formulario.style.display = 'none';
        }
      }
    });

    // Cerrar formulario con ESC
    document.addEventListener('keydown', function(event) {
      if (event.key === 'Escape') {
        var formulario = document.getElementById('formularioCaja');
        if (formulario) {
          formulario.style.display = 'none';
        }
      }
    });

    // Funciones del sidebar mejoradas
    function w3_open() {
      document.getElementById("mySidebar").style.display = "block";
      document.querySelector(".menu-btn").style.display = "none";
      document.body.classList.add('sidebar-open');
    }

    function w3_close() {
      document.getElementById("mySidebar").style.display = "none";
      document.querySelector(".menu-btn").style.display = "block";
      document.body.classList.remove('sidebar-open');
    }
  </script>

</body>

</html>