<?php
require_once '../../includes/config.php';
require_once '../../includes/auth_functions.php';
require_once '../../includes/database.php';

// Verificar permisos (solo admin puede editar usuarios)
$auth->checkRoleAccess(ROLE_ADMIN);

// Verificar que se haya proporcionado un ID de usuario
if (!isset($_GET['id'])) {
    header('Location: manage_users.php');
    exit();
}

$userId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($userId === false || $userId === null) {
    header('Location: manage_users.php');
    exit();
}

$error = '';
$success = '';

// Obtener información del usuario a editar
try {
    $sql = "SELECT id, nombre, Correo, id_role FROM usuarios WHERE id = ?";
    $result = $db->executeQuery($sql, [$userId], 'i');
    $user = $result->fetch_assoc();
    
    if (!$user) {
        header('Location: manage_users.php');
        exit();
    }
} catch (Exception $e) {
    error_log("Error al obtener usuario: " . $e->getMessage());
    header('Location: manage_users.php');
    exit();
}

// Obtener roles disponibles
$roles = [];
$result = $db->executeQuery("SELECT id, nombre FROM roles WHERE id > 1 ORDER BY id");
while ($row = $result->fetch_assoc()) {
    $roles[$row['id']] = $row['nombre'];
}

// Procesar formulario de edición
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING));
    $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $password = trim(filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING));
    $role = filter_input(INPUT_POST, 'role', FILTER_VALIDATE_INT);
    
    // Validaciones básicas
    if (empty($name) || empty($email) || $role === false) {
        $error = 'Nombre, email y rol son campos requeridos';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo electrónico no es válido';
    } elseif (!empty($password) && strlen($password) < 8) {
        $error = 'La contraseña debe tener al menos 8 caracteres';
    } elseif (!array_key_exists($role, $roles)) {
        $error = 'Rol seleccionado no válido';
    } else {
        try {
            // Verificar si el email ya existe (excluyendo el usuario actual)
            $sql = "SELECT id FROM usuarios WHERE Correo = ? AND id != ?";
            $result = $db->executeQuery($sql, [$email, $userId], 'si');
            
            if ($result->num_rows > 0) {
                $error = 'El correo electrónico ya está registrado por otro usuario';
            } else {
                // Actualizar usuario (con o sin contraseña)
                if (!empty($password)) {
                    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                    $sql = "UPDATE usuarios SET nombre = ?, Correo = ?, contrasenia = ?, id_role = ? WHERE id = ?";
                    $db->executeQuery($sql, [$name, $email, $hashedPassword, $role, $userId], 'sssii');
                } else {
                    $sql = "UPDATE usuarios SET nombre = ?, Correo = ?, id_role = ? WHERE id = ?";
                    $db->executeQuery($sql, [$name, $email, $role, $userId], 'ssii');
                }
                
                $success = 'Usuario actualizado exitosamente';
                
                // Actualizar datos del usuario en la variable
                $user['nombre'] = $name;
                $user['Correo'] = $email;
                $user['id_role'] = $role;
            }
        } catch (Exception $e) {
            error_log("Error al actualizar usuario: " . $e->getMessage());
            $error = 'Ocurrió un error al actualizar el usuario';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuario - Sistema de Inventario</title>
  <link rel="stylesheet" href="../../css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

  <?php include '../../menu.php'; ?>

  <main class="container main-content">
    <div class="card">
      <h1 class="page-title"><i class="fas fa-user-edit"></i> Editar Usuario</h1>
      
      <?php if ($error): ?>
      <div class="alert alert-danger">
        <?php echo htmlspecialchars($error); ?>
      </div>
      <?php endif; ?>
      
      <?php if ($success): ?>
      <div class="alert alert-success">
        <?php echo htmlspecialchars($success); ?>
      </div>
      <?php endif; ?>
      
      <form method="POST" class="user-form">
        <div class="form-row">
          <div class="form-group">
            <label for="name"><i class="fas fa-user"></i> Nombre Completo</label>
            <input type="text" id="name" name="name" class="form-control" 
                   value="<?php echo htmlspecialchars($user['nombre']); ?>" required>
          </div>
          
          <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> Correo Electrónico</label>
            <input type="email" id="email" name="email" class="form-control" 
                   value="<?php echo htmlspecialchars($user['Correo']); ?>" required>
          </div>
        </div>
        
        <div class="form-row">
          <div class="form-group">
            <label for="password"><i class="fas fa-lock"></i> Nueva Contraseña</label>
            <div class="password-container">
              <input type="password" id="password" name="password" class="form-control">
              <button type="button" class="toggle-password" onclick="togglePassword()">
                <i class="fas fa-eye"></i>
              </button>
            </div>
            <small class="text-muted">Dejar en blanco para mantener la contraseña actual</small>
          </div>
          
          <div class="form-group">
            <label for="role"><i class="fas fa-user-tag"></i> Rol</label>
            <select id="role" name="role" class="form-control" required>
              <option value="">Seleccione un rol...</option>
              <?php foreach ($roles as $id => $name): ?>
                <option value="<?php echo $id; ?>" <?php echo ($user['id_role'] == $id) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($name); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        
        <div class="form-group">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Guardar Cambios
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
      
      if (password.length > 0 && password.length < 8) {
        e.preventDefault();
        alert('La contraseña debe tener al menos 8 caracteres');
        return false;
      }
      
      return true;
    });
  </script>
</body>
</html>