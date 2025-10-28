<?php
session_start();
include 'conexion/conexion.php';
$conexion = conexion();

$nombreApellido = isset($_POST['nombreApellido']) ? trim($_POST['nombreApellido']) : (isset($_POST['nombre']) ? trim($_POST['nombre']) : null);
$email = isset($_POST['email']) ? trim($_POST['email']) : (isset($_POST['usuario']) ? trim($_POST['usuario']) : null);
$telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '0000000000';
$id_ciudad = isset($_POST['id_ciudad']) && is_numeric($_POST['id_ciudad']) ? (int)$_POST['id_ciudad'] : 1;
$rol = isset($_POST['rol']) ? $_POST['rol'] : 'usuario';
$login = isset($_POST['login']) ? trim($_POST['login']) : (isset($_POST['usuario']) ? trim($_POST['usuario']) : null);
$clave = isset($_POST['clave']) ? $_POST['clave'] : '';
$fecha = date('Y-m-d H:i:s');

// Normalizar rol (si viene como número desde usuarios.php)
if (is_numeric($rol)) {
  $rol = ((int)$rol === 1) ? 'admin' : 'usuario';
}

// Completar email solo si falta totalmente
if (empty($email)) {
  $email = 'sin-email@example.com';
}

// Validación básica de campos obligatorios
if (empty($nombreApellido) || empty($login) || empty($clave)) {
  http_response_code(400);
  echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'><link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet' /></head><body>";
  echo "<div class='container mt-5'><div class='alert alert-danger'>❌ Faltan campos obligatorios: Nombre, Usuario y Clave.</div>";
  echo "<a href='registrouser.php' class='btn btn-primary'>Volver</a></div></body></html>";
  exit;
}

// Encriptar la contraseña
$claveHash = password_hash($clave, PASSWORD_DEFAULT);

// Verificar si ya existe el login
$stmt = $conexion->prepare("SELECT COUNT(*) FROM inicio_usuario WHERE login = ?");
$stmt->bind_param("s", $login);
$stmt->execute();
$stmt->bind_result($existe);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registro de Usuario - Inventario de la Moda</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- W3CSS para sidebar -->
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css" />

  <style>
    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #2c3e50 0%, #34495e 50%, #2c3e50 100%);
      min-height: 100vh;
      font-family: Arial, sans-serif;
      color: #2c3e50;
    }

    .wrapper {
      padding: 20px;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .formulario-humo {
      background: linear-gradient(135deg, rgba(255, 250, 240, 0.95), rgba(255, 245, 235, 0.95));
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
      border: 2px solid rgba(52, 152, 219, 0.3);
      backdrop-filter: blur(10px);
      width: 100%;
      max-width: 650px;
      position: relative;
      overflow: hidden;
      text-align: left;
    }

    .formulario-humo::before {
      content: '';
      position: absolute;
      top: 0; left: -100%; width: 100%; height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
      animation: shine 3s infinite;
      pointer-events: none;
    }
    @keyframes shine { 0% { left: -100%; } 100% { left: 100%; } }

    h2 {
      color: #2c3e50;
      text-align: center;
      font-weight: 700;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
      margin-bottom: 20px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .form-label { color: #2c3e50; font-weight: 600; margin-bottom: 8px; font-size: 0.95rem; }
    .form-control, .form-select {
      border: 2px solid rgba(52, 152, 219, 0.3);
      border-radius: 10px;
      padding: 12px 15px;
      font-size: 14px;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.9);
      color: #2c3e50;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .form-control:focus, .form-select:focus {
      border-color: #3498db;
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
      background: white;
      transform: translateY(-1px);
    }

    .btn-primary, .btn-success {
      border: none;
      color: white;
      box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
      background: linear-gradient(135deg, #3498db, #2980b9);
    }
    .btn-primary:hover, .btn-success:hover {
      background: linear-gradient(135deg, #2980b9, #3498db);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(52, 152, 219, 0.6);
    }

    /* Sidebar */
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
    #mySidebar { background-color: rgba(0, 0, 0, 0.8); color: #fffaf0; }
    #mySidebar a, #mySidebar button { background-color: transparent !important; color: #fffaf0 !important; }
    #mySidebar a:hover, #mySidebar button:hover { background-color: rgba(255, 255, 255, 0.1) !important; }

    @media (max-width: 768px) {
      .wrapper { padding: 10px; }
      .formulario-humo { padding: 25px; margin: 10px; }
      h2 { font-size: 1.6rem; }
    }
  </style>
</head>

<body>

  <!-- Botón menú -->
  <button class="menu-btn" onclick="w3_open()">☰</button>

  <!-- Sidebar -->
  <div class="w3-sidebar w3-bar-block w3-card w3-animate-left" style="display:none; width:250px;" id="mySidebar">
    <button class="w3-bar-item w3-button" onclick="w3_close()">Cerrar ×</button>
    <a href="index.php" class="w3-bar-item w3-button">Inicio</a>
    <a href="registroprod.php" class="w3-bar-item w3-button">Crear productos</a>
    <a href="registro_usuario.php" class="w3-bar-item w3-button">Registro de usuario</a>
    <a href="#" class="w3-bar-item w3-button">Accesorios</a>
    <a href="#" class="w3-bar-item w3-button">Prendas</a>
    <a href="#" class="w3-bar-item w3-button">Calzado</a>
  </div>

  <!-- Contenido centrado -->
  <div class="wrapper">
    <div class="formulario-humo">
      <h2>Registro de Usuario</h2>

      <?php if ($existe > 0): ?>
        <div class="alert alert-danger" role="alert">
          El usuario <strong><?php echo htmlspecialchars($login); ?></strong> ya existe. <a href="registrouser.php">Intentar nuevamente</a>
        </div>
      <?php else: 
        // Solo intentar insertar si no existe
        $stmt = $conexion->prepare("INSERT INTO inicio_usuario (nombreApellido, email, id_ciudad, telefono, rol, login, clave, fechaCreacion, fechaModificacion) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssissssss", $nombreApellido, $email, $id_ciudad, $telefono, $rol, $login, $claveHash, $fecha, $fecha);

        if ($stmt->execute()): ?>
          <div class="alert alert-success" role="alert">
            Usuario registrado exitosamente. <a href="index.php">Ir al inicio</a>
          </div>
        <?php else: ?>
          <div class="alert alert-danger" role="alert">
            Error al registrar: <?php echo htmlspecialchars($stmt->error); ?>
          </div>
        <?php
        endif;
        $stmt->close();
        $conexion->close();
      endif;
      ?>
    </div>
  </div>

  <!-- Script sidebar -->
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

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
