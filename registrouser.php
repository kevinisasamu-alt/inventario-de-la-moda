<?php
include 'proteger.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Registrar Usuario</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/5/w3.css" />

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

  <style>
    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #2c3e50 0%, #34495e 50%, #2c3e50 100%);
      min-height: 100vh;
      font-family: Arial, sans-serif;
    }

    .wrapper {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }

    .formulario-humo {
      background: linear-gradient(135deg, rgba(255, 250, 240, 0.95), rgba(255, 245, 235, 0.95));
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
      border: 2px solid rgba(52, 152, 219, 0.3);
      backdrop-filter: blur(10px);
      max-width: 600px;
      width: 100%;
      position: relative;
      overflow: hidden;
    }

    /* Títulos principales */
    h2 {
      color: #2c3e50;
      text-align: center;
      font-weight: 700;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
      margin-bottom: 30px;
      font-size: 2rem;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    /* Labels */
    .form-label {
      color: #2c3e50;
      font-weight: 600;
      margin-bottom: 8px;
      font-size: 0.95rem;
    }

    /* Inputs y selects */
    .form-control, .form-select {
      border: 2px solid rgba(52, 152, 219, 0.3);
      border-radius: 10px;
      padding: 12px 15px;
      font-size: 14px;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.9);
      color: #2c3e50;
      margin-bottom: 15px;
    }

    .form-control:focus, .form-select:focus {
      border-color: #3498db;
      box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
      background: white;
      outline: none;
    }

    /* Botón */
    .btn {
      border-radius: 25px;
      padding: 12px 30px;
      font-weight: 600;
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 1px;
      transition: all 0.3s ease;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      margin-top: 10px;
      width: 100%;
    }

    .btn-success {
      background: linear-gradient(135deg, #27ae60, #2ecc71);
      border: none;
      color: white;
      box-shadow: 0 4px 15px rgba(39, 174, 96, 0.4);
    }

    .btn-success:hover {
      background: linear-gradient(135deg, #2ecc71, #27ae60);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(39, 174, 96, 0.6);
      color: white;
    }

    /* Sidebar styles */
    .menu-btn {
      position: fixed;
      top: 20px;
      left: 20px;
      z-index: 9999;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border: none;
      padding: 12px 18px;
      font-size: 18px;
      cursor: pointer;
      border-radius: 25px;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
      transition: all 0.3s ease;
      font-weight: 600;
    }

    .menu-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
      background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }

    #mySidebar {
      background: linear-gradient(180deg, #2c3e50 0%, #34495e 50%, #2c3e50 100%);
      color: #ecf0f1;
      box-shadow: 5px 0 25px rgba(0,0,0,0.3);
      border-right: 3px solid #3498db;
    }

    #mySidebar a,
    #mySidebar button {
      background-color: transparent !important;
      color: #ecf0f1 !important;
      transition: all 0.3s ease;
    }

    #mySidebar a:hover,
    #mySidebar button:hover {
      background: linear-gradient(90deg, rgba(52, 152, 219, 0.8), rgba(52, 152, 219, 0.6)) !important;
      color: white !important;
      transform: translateX(10px);
      box-shadow: inset 0 0 20px rgba(52, 152, 219, 0.3);
    }

    /* Efectos adicionales */
    .formulario-humo::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
      animation: shine 3s infinite;
      pointer-events: none;
    }

    @keyframes shine {
      0% { left: -100%; }
      100% { left: 100%; }
    }

    /* Responsive */
    @media (max-width: 768px) {
      .wrapper {
        padding: 10px;
      }
      
      .formulario-humo {
        padding: 25px;
        margin: 10px;
      }
      
      h2 {
        font-size: 1.6rem;
      }
      
      .menu-btn {
        top: 10px;
        left: 10px;
        padding: 10px 15px;
        font-size: 16px;
      }
    }

    /* Iconos en labels */
    .form-label i {
      margin-right: 8px;
      color: #3498db;
    }
  </style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="wrapper">
  <div class="container formulario-humo">
    <h2 class="mb-4"><i class="fas fa-user-plus"></i> Registro de Usuario</h2>
    <form method="POST" action="procesar_registro_usuario.php">
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label"><i class="fas fa-user"></i>Nombre completo</label>
          <input type="text" name="nombreApellido" class="form-control" placeholder="Ingrese nombre y apellido" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label"><i class="fas fa-envelope"></i>Email</label>
          <input type="email" name="email" class="form-control" placeholder="correo@ejemplo.com" required>
        </div>
      </div>
      
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label"><i class="fas fa-phone"></i>Teléfono</label>
          <input type="text" name="telefono" class="form-control" placeholder="Número de teléfono" required>
        </div>
        <div class="col-md-6 mb-3">
          <label for="id_ciudad" class="form-label"><i class="fas fa-map-marker-alt"></i>Ciudad</label>
          <select name="id_ciudad" id="id_ciudad" class="form-select" required>
            <option value="">Seleccione una ciudad</option>
            <?php
              include 'conexion/conexion.php';
              $conexion = conexion();
              $resultado = mysqli_query($conexion, "SELECT idCiudad, nombre FROM inicio_ciudad ORDER BY nombre");
              while ($fila = mysqli_fetch_assoc($resultado)) {
                  echo "<option value='" . $fila['idCiudad'] . "'>" . htmlspecialchars($fila['nombre']) . "</option>";
              }
              mysqli_close($conexion);
            ?>
          </select>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label"><i class="fas fa-user-shield"></i>Rol</label>
          <select name="rol" class="form-select" required>
            <option value="">Seleccione un rol</option>
            <option value="admin">Administrador</option>
            <option value="usuario">Usuario</option>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label"><i class="fas fa-id-badge"></i>Login</label>
          <input type="text" name="login" class="form-control" placeholder="Nombre de usuario" required>
        </div>
      </div>
      
      <div class="mb-3">
        <label class="form-label"><i class="fas fa-lock"></i>Contraseña</label>
        <input type="password" name="clave" class="form-control" placeholder="Contraseña segura" required>
      </div>
      
      <div class="text-center">
        <button type="submit" class="btn btn-success">
          <i class="fas fa-user-plus"></i> Registrar Usuario
        </button>
      </div>
    </form>
  </div>
</div>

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
