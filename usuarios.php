<?php include 'proteger.php'; 
// Manejo de acciones (actualizar/eliminar) antes de cualquier salida
require_once 'conexion/conexion.php';
$__cx = conexion();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_action'])) {
  $action = $_POST['user_action'];
  if ($action === 'update_user') {
    $id = (int)($_POST['id'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $id_ciudad = (int)($_POST['id_ciudad'] ?? 1);
    $rol = trim($_POST['rol'] ?? 'usuario');
    $login = trim($_POST['login'] ?? '');
    if ($id > 0 && $nombre !== '' && $login !== '') {
      $stmt = mysqli_prepare($__cx, "UPDATE inicio_usuario SET nombreApellido=?, email=?, id_ciudad=?, telefono=?, rol=?, login=? WHERE id=?");
      mysqli_stmt_bind_param($stmt, 'ssisssi', $nombre, $email, $id_ciudad, $telefono, $rol, $login, $id);
      mysqli_stmt_execute($stmt);
      mysqli_stmt_close($stmt);
    }
    header('Location: usuarios.php');
    exit;
  }
  if ($action === 'delete_user') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
      $stmt = mysqli_prepare($__cx, "DELETE FROM inicio_usuario WHERE id = ?");
      mysqli_stmt_bind_param($stmt, 'i', $id);
      mysqli_stmt_execute($stmt);
      mysqli_stmt_close($stmt);
    }
    header('Location: usuarios.php');
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gestión de Usuarios - Inventario de la Moda</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- W3CSS para sidebar -->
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
          align-items: center;
          justify-content: center;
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
          max-width: 1200px;
          width: 100%;
          position: relative;
          overflow: hidden;
        }

        /* Títulos principales */
        h1 {
          color: #2c3e50;
          text-align: center;
          font-weight: 700;
          text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
          margin-bottom: 30px;
          font-size: 2.2rem;
          background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
          -webkit-background-clip: text;
          -webkit-text-fill-color: transparent;
          background-clip: text;
        }

        /* Formularios */
        .form-container {
          background: rgba(255, 255, 255, 0.9);
          padding: 30px;
          border-radius: 10px;
          margin-bottom: 30px;
          box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .form-label {
          color: #2c3e50;
          font-weight: 600;
          margin-bottom: 8px;
          font-size: 0.95rem;
        }

        .form-control, .form-select {
          border: 2px solid rgba(52, 152, 219, 0.3);
          border-radius: 10px;
          padding: 12px 15px;
          font-size: 14px;
          transition: all 0.3s ease;
          background: rgba(255, 255, 255, 0.9);
          color: #2c3e50;
        }

        .form-control:focus, .form-select:focus {
          border-color: #3498db;
          box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
          background: white;
        }

        /* Botones */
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
          margin: 5px;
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

        .btn-primary {
          background: linear-gradient(135deg, #3498db, #2980b9);
          border: none;
          color: white;
          box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
        }

        .btn-primary:hover {
          background: linear-gradient(135deg, #2980b9, #3498db);
          transform: translateY(-2px);
          box-shadow: 0 6px 20px rgba(52, 152, 219, 0.6);
          color: white;
        }

        /* Tablas */
        table {
          width: 100%;
          border-collapse: collapse;
          margin-top: 20px;
          background: rgba(255, 255, 255, 0.9);
          border-radius: 10px;
          overflow: hidden;
          box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        th {
          background: linear-gradient(135deg, #3498db, #2980b9);
          color: white;
          padding: 15px;
          text-align: left;
          font-weight: 600;
          text-transform: uppercase;
          letter-spacing: 1px;
          font-size: 0.9rem;
        }

        td {
          padding: 12px 15px;
          border-bottom: 1px solid rgba(52, 152, 219, 0.1);
          color: #2c3e50;
          font-weight: 500;
        }

        tr:hover {
          background: rgba(52, 152, 219, 0.05);
        }

        /* Enlaces de acciones */
        td a {
          color: #3498db;
          text-decoration: none;
          font-weight: 600;
          margin-right: 10px;
          padding: 5px 10px;
          border-radius: 5px;
          transition: all 0.3s ease;
        }

        td a:hover {
          background: #3498db;
          color: white;
          transform: translateY(-1px);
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

        /* Responsive */
        @media (max-width: 768px) {
          .wrapper {
            padding: 10px;
          }
          
          .formulario-humo {
            padding: 25px;
            margin: 10px;
          }
          
          h1 {
            font-size: 1.8rem;
          }
          
          .menu-btn {
            top: 10px;
            left: 10px;
            padding: 10px 15px;
            font-size: 16px;
          }

          table {
            font-size: 0.9rem;
          }

          th, td {
            padding: 10px 8px;
          }

          .form-container {
            padding: 20px;
          }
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

        /* Alertas y mensajes */
        .alert {
          border-radius: 10px;
          border: none;
          padding: 15px 20px;
          margin-bottom: 20px;
          font-weight: 500;
        }

        .alert-success {
          background: linear-gradient(135deg, rgba(39, 174, 96, 0.1), rgba(46, 204, 113, 0.1));
          color: #27ae60;
          border-left: 4px solid #27ae60;
        }

        .alert-danger {
          background: linear-gradient(135deg, rgba(231, 76, 60, 0.1), rgba(192, 57, 43, 0.1));
          color: #e74c3c;
          border-left: 4px solid #e74c3c;
        }

        /* Iconos */
        .fa {
          margin-right: 8px;
        }
      </style>
</head>

<body>
  <?php include 'menu.php'; ?>

  <div class="wrapper">
    <div class="container formulario-humo">
      <h1><i class="fas fa-users"></i>Gestión de Usuarios</h1>

      <!-- Formulario para agregar usuario -->
      <div class="form-container">
        <h3><i class="fas fa-user-plus"></i>Agregar Nuevo Usuario</h3>
        <form method="post" action="procesar_registro_usuario.php">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="nombre" class="form-label">Nombre Completo</label>
              <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>
            <div class="col-md-6 mb-3">
              <label for="email" class="form-label">Correo</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="correo@dominio.com" required>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="usuario" class="form-label">Usuario (Login)</label>
              <input type="text" class="form-control" id="usuario" name="usuario" required>
            </div>
            <div class="col-md-6 mb-3">
              <label for="clave" class="form-label">Contraseña</label>
              <input type="password" class="form-control" id="clave" name="clave" required>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="rol" class="form-label">Rol</label>
              <select class="form-select" id="rol" name="rol" required>
                <option value="">Seleccionar rol...</option>
                <option value="1">Administrador</option>
                <option value="2">Usuario</option>
              </select>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="telefono" class="form-label">Teléfono</label>
              <input type="text" class="form-control" id="telefono" name="telefono" placeholder="Número de teléfono" required>
            </div>
            <div class="col-md-6 mb-3">
              <label for="id_ciudad" class="form-label">Ciudad</label>
              <select class="form-select" id="id_ciudad" name="id_ciudad" required>
                <option value="">Seleccione una ciudad</option>
                <?php
                  require_once 'conexion/conexion.php';
                  $connCiudades = conexion();
                  $rsC = mysqli_query($connCiudades, "SELECT idCiudad, nombre FROM inicio_ciudad ORDER BY nombre");
                  while ($c = mysqli_fetch_assoc($rsC)) {
                    echo "<option value='{$c['idCiudad']}'>" . htmlspecialchars($c['nombre']) . "</option>";
                  }
                  mysqli_close($connCiudades);
                ?>
              </select>
            </div>
          </div>
          <div class="text-center">
            <button type="submit" class="btn btn-success">
              <i class="fas fa-user-plus"></i>Agregar Usuario
            </button>
          </div>
        </form>
      </div>

      <!-- Lista de usuarios -->
      <div class="form-container">
        <h3><i class="fas fa-list"></i>Lista de Usuarios</h3>
        
        <?php
          require_once 'conexion/conexion.php';
          $conexion = conexion();
          $sql = "SELECT id, nombreApellido AS nombre, email AS correo, rol, fechaCreacion, telefono, id_ciudad, login
                  FROM inicio_usuario 
                  ORDER BY id DESC";
          $res = mysqli_query($conexion, $sql);
        ?>

        <table class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Usuario (Correo)</th>
              <th>Rol</th>
              <th>Fecha Registro</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($res && mysqli_num_rows($res) > 0): ?>
              <?php while ($u = mysqli_fetch_assoc($res)): ?>
                <tr>
                  <td><?php echo (int)$u['id']; ?></td>
                  <td><?php echo htmlspecialchars($u['nombre']); ?></td>
                  <td><?php echo htmlspecialchars($u['correo']); ?></td>
                  <td><?php echo htmlspecialchars($u['rol'] ?? 'Sin rol'); ?></td>
                  <td><?php echo htmlspecialchars($u['fechaCreacion'] ?? ''); ?></td>
                  <td>
                    <a href="#" title="Editar" class="text-primary"
                       onclick="openEditUser(this); return false;"
                       data-id="<?php echo (int)$u['id']; ?>"
                       data-nombre="<?php echo htmlspecialchars($u['nombre']); ?>"
                       data-email="<?php echo htmlspecialchars($u['correo']); ?>"
                       data-telefono="<?php echo htmlspecialchars($u['telefono'] ?? ''); ?>"
                       data-idciudad="<?php echo (int)($u['id_ciudad'] ?? 1); ?>"
                       data-rol="<?php echo htmlspecialchars($u['rol'] ?? 'usuario'); ?>"
                       data-login="<?php echo htmlspecialchars($u['login'] ?? ''); ?>"
                    >Editar</a>
                    <form method="post" style="display:inline;" onsubmit="return confirm('¿Eliminar usuario <?php echo addslashes($u['nombre']); ?>?');">
                      <input type="hidden" name="user_action" value="delete_user">
                      <input type="hidden" name="id" value="<?php echo (int)$u['id']; ?>">
                      <button type="submit" class="btn btn-link text-danger p-0 m-0" style="text-decoration:none;">Eliminar</button>
                    </form>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" style="text-align: center; color: #7f8c8d; font-style: italic;">
                  No hay usuarios registrados
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Botones de navegación -->
      <div class="text-center mt-4">
        <a href="registroprod.php" class="btn btn-primary">
          <i class="fas fa-plus-circle"></i>Registrar Producto
        </a>
        <a href="ver_productos.php" class="btn btn-primary">
          <i class="fas fa-box"></i>Ver Inventario
        </a>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Modal Editar Usuario -->
  <div class="modal fade" id="modalEditUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Editar Usuario</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form method="post">
          <div class="modal-body">
            <input type="hidden" name="user_action" value="update_user">
            <input type="hidden" name="id" id="edit_id">
            <div class="mb-3">
              <label class="form-label">Nombre</label>
              <input type="text" class="form-control" name="nombre" id="edit_nombre" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Correo</label>
              <input type="email" class="form-control" name="email" id="edit_email">
            </div>
            <div class="mb-3">
              <label class="form-label">Usuario (Login)</label>
              <input type="text" class="form-control" name="login" id="edit_login" required>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Teléfono</label>
                <input type="text" class="form-control" name="telefono" id="edit_telefono">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Ciudad</label>
                <select class="form-select" name="id_ciudad" id="edit_id_ciudad" required>
                  <option value="">Seleccione una ciudad</option>
                  <?php
                    require_once 'conexion/conexion.php';
                    $connMod = conexion();
                    $rsCM = mysqli_query($connMod, "SELECT idCiudad, nombre FROM inicio_ciudad ORDER BY nombre");
                    while ($ci = mysqli_fetch_assoc($rsCM)) {
                      echo "<option value='{$ci['idCiudad']}'>" . htmlspecialchars($ci['nombre']) . "</option>";
                    }
                    mysqli_close($connMod);
                  ?>
                </select>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Rol</label>
              <select class="form-select" name="rol" id="edit_rol" required>
                <option value="admin">Administrador</option>
                <option value="usuario">Usuario</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-success">Guardar cambios</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    function openEditUser(anchor) {
      const d = anchor.dataset;
      document.getElementById('edit_id').value = d.id || '';
      document.getElementById('edit_nombre').value = d.nombre || '';
      document.getElementById('edit_email').value = d.email || '';
      document.getElementById('edit_login').value = d.login || '';
      document.getElementById('edit_telefono').value = d.telefono || '';
      const selCiudad = document.getElementById('edit_id_ciudad');
      if (d.idciudad) selCiudad.value = d.idciudad;
      const selRol = document.getElementById('edit_rol');
      if (d.rol) selRol.value = d.rol;
      const modal = new bootstrap.Modal(document.getElementById('modalEditUser'));
      modal.show();
    }
  </script>
</body>
</html>