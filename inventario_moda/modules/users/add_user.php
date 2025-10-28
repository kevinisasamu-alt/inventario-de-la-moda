<?php
require_once '../../includes/config.php';
require_once '../../includes/auth_functions.php';
require_once '../../includes/database.php';

// Verificar permisos y referencia
$auth->checkRoleAccess(ROLE_ADMIN);

// Verificar si viene desde manage_users.php
if (!isset($_SERVER['HTTP_REFERER']) || strpos($_SERVER['HTTP_REFERER'], 'manage_users.php') === false) {
    header('Location: manage_users.php');
    exit();
}

$error = '';
$success = '';

// Obtener roles disponibles (excluyendo el rol de admin si es necesario)
$roles = [];
$result = $db->executeQuery("SELECT id, nombre FROM roles WHERE id > 1 ORDER BY id");
while ($row = $result->fetch_assoc()) {
    $roles[$row['id']] = $row['nombre'];
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING));
    $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $password = trim(filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING));
    $role = filter_input(INPUT_POST, 'role', FILTER_VALIDATE_INT);
    
    // Validaciones
    if (empty($name) || empty($email) || empty($password) || $role === false) {
        $error = 'Todos los campos son requeridos';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo electrónico no es válido';
    } elseif (strlen($password) < 8) {
        $error = 'La contraseña debe tener al menos 8 caracteres';
    } elseif (!array_key_exists($role, $roles)) {
        $error = 'Rol seleccionado no válido';
    } else {
        try {
            // Verificar si el email ya existe
            $sql = "SELECT id FROM usuarios WHERE Correo = ?";
            $result = $db->executeQuery($sql, [$email], 's');
            
            if ($result->num_rows > 0) {
                $error = 'El correo electrónico ya está registrado';
            } else {
                // Hash de la contraseña
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                
                // Insertar nuevo usuario
                $sql = "INSERT INTO usuarios (nombre, Correo, contrasenia, id_role) VALUES (?, ?, ?, ?)";
                $db->executeQuery($sql, [$name, $email, $hashedPassword, $role], 'sssi');
                
                $success = 'Usuario registrado exitosamente';
                
                // Redirigir después de 2 segundos
                header('Refresh: 2; URL=manage_users.php');
            }
        } catch (Exception $e) {
            error_log("Error al registrar usuario: " . $e->getMessage());
            $error = 'Ocurrió un error al registrar el usuario';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Usuario - Sistema de Inventario</title>
  <link rel="stylesheet" href="../../css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

  <?php include '../../menu.php'; ?>

  <main class="container main-content">
    <div class="card">
      <h1 class="page-title"><i class="fas fa-user-plus"></i> Agregar Nuevo Usuario</h1>
      
      <?php if ($error): ?>
      <div class="alert alert-danger">
        <?php echo htmlspecialchars($error); ?>
      </div>
      <?php endif; ?>
      
      <?php if ($success): ?>
      <div class="alert alert-success">
        <?php echo htmlspecialchars($success); ?>
        <p>Redirigiendo a la gestión de usuarios...</p>
      </div>
      <?php endif; ?>
      
      <form method="POST" class="user-form">
        <div class="form-row">
          <div class="form-group">
            <label for="name"><i class="fas fa-user"></i> Nombre Completo</label>
            <input type="text" id="name" name="name" class="form-control" 
                   value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" required>
          </div>
          
          <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> Correo Electrónico</label>
            <input type="email" id="email" name="email" class="form-control" 
                   value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
          </div>
        </div>
        
        <div class="form-row">
          <div class="form-group">
            <label for="password"><i class="fas fa-lock"></i> Contraseña</label>
            <div class="password-container">
              <input type="password" id="password" name="password" class="form-control" required>
              <button type="button" class="toggle-password" onclick="togglePassword()">
                <i class="fas fa-eye"></i>
              </button>
            </div>
            <small class="text-muted">Mínimo 8 caracteres</small>
          </div>
          
          <div class="form-group">
            <label for="role"><i class="fas fa-user-tag"></i> Rol</label>
            <select id="role" name="role" class="form-control" required>
              <option value="">Seleccione un rol...</option>
              <?php foreach ($roles as $id => $name): ?>
                <option value="<?php echo $id; ?>" <?php echo (isset($role) && $role == $id) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($name); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        
        <div class="form-group">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Registrar Usuario
          </button>
          <a href="manage_users.php" class="btn btn-secondary">
            <i class="fas fa-times"></i> Cancelar
          </a>
        </div>
      </form>
    </div>
  </main>

  <?php include '../../footer.php'; ?>

  <script>
    // Mostrar/ocultar contraseña
    function togglePassword() {
      const passwordField = document.getElementById('password');
      const toggleIcon = document.querySelector('.toggle-password i');
      
      if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');
      } else {
        passwordField.type = 'password';
        toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');
      }
    }
    
    // Validación de formulario del lado del cliente
    document.querySelector('.user-form').addEventListener('submit', function(e) {
      const password = document.getElementById('password').value;
      
      if (password.length < 8) {
        e.preventDefault();
        alert('La contraseña debe tener al menos 8 caracteres');
        return false;
      }
      
      return true;
    });
  </script>
</body>
</html>