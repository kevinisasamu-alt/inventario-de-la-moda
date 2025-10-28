<?php
require_once '../includes/config.php';
require_once '../includes/auth_functions.php';

if ($auth->isLoggedIn()) {
    header('Location: ' . DASHBOARD_URL);
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);
    
    $result = $auth->login($email, $password);
    
    if ($result['success']) {
        header('Location: ' . $result['redirect']);
        exit();
    } else {
        $error = $result['message'];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión - Sistema de Inventario</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>

    body {
      margin: 0;
      padding: 0;
      background-image: url('imagenes/imagen de inicio.jpeg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
      font-family: Arial, sans-serif;
    }

    :root {
      --primary-color:rgb(102, 141, 226);
      --primary-dark:rgb(64, 182, 109);
      --danger-color: #e74c3c;
      --light-color: #f8f9fa;
      --dark-color: #343a40;
      --gray-color: #6c757d;
      --border-radius: 8px;
      --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    
    body {
      background: linear-gradient(135deg,rgb(0, 0, 0) 0%,rgb(0, 0, 0) 100%);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 20px;
    }
    
    .login-container {
      background: white;
      width: 100%;
      max-width: 450px;
      padding: 40px;
      border-radius: var(--border-radius);
      box-shadow: var(--box-shadow);
      text-align: center;
      animation: fadeIn 0.5s ease;
    }
    
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .login-container h2 {
      color: var(--dark-color);
      margin-bottom: 30px;
      font-size: 28px;
      font-weight: 600;
    }
    
    .logo {
      width: 80px;
      height: 80px;
      margin-bottom: 20px;
      object-fit: contain;
    }
    
    .error-message {
      background-color: rgba(245, 125, 125, 0.1);
      color: var(--danger-color);
      padding: 12px;
      border-radius: var(--border-radius);
      margin-bottom: 20px;
      border-left: 4px solid var(--danger-color);
      text-align: left;
    }
    
    .form-group {
      margin-bottom: 20px;
      text-align: left;
    }
    
    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: var(--dark-color);
    }
    
    .input-field {
      position: relative;
    }
    
    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px 15px 12px 40px;
      border: 1px solid #ddd;
      border-radius: var(--border-radius);
      font-size: 16px;
      transition: all 0.3s;
    }
    
    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus {
      outline: none;
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
    }
    
    .input-icon {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-color);
    }
    
    button[type="submit"] {
      background-color: var(--primary-color);
      color: white;
      border: none;
      padding: 14px;
      width: 100%;
      border-radius: var(--border-radius);
      font-size: 16px;
      font-weight: 500;
      cursor: pointer;
      transition: background-color 0.3s;
      margin-top: 10px;
    }
    
    button[type="submit"]:hover {
      background-color: var(--primary-dark);
    }
    
    .extras {
      margin-top: 25px;
      font-size: 14px;
      color: var(--gray-color);
    }
    
    .extras a {
      color: var(--primary-color);
      text-decoration: none;
    }
    
    .extras a:hover {
      text-decoration: underline;
    }
    
    .lockout-message {
      color: var(--danger-color);
      font-weight: 500;
      margin-top: 15px;
    }
    
    @media (max-width: 480px) {
      .login-container {
        padding: 30px 20px;
      }
      
      .login-container h2 {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <!-- Puedes agregar un logo aquí -->
    <!-- <img src="../images/logo.png" alt="Logo" class="logo"> -->
    
    <h2><i class="fas fa-lock" style="margin-right: 10px;"></i>Iniciar Sesión</h2>
    
    <?php if ($error): ?>
    <div class="error-message">
      <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i>
      <?php echo htmlspecialchars($error); ?>
    </div>
    <?php endif; ?>
    
    <form method="POST" action="">
      <div class="form-group">
        <label for="email">Correo Electrónico</label>
        <div class="input-field">
          <i class="fas fa-envelope input-icon"></i>
          <input type="email" id="email" name="email" placeholder="tucorreo@ejemplo.com" required>
        </div>
      </div>
      
      <div class="form-group">
        <label for="password">Contraseña</label>
        <div class="input-field">
          <i class="fas fa-lock input-icon"></i>
          <input type="password" id="password" name="password" placeholder="••••••••" required>
        </div>
      </div>
      
      <button type="submit">
        <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>Iniciar Sesión
      </button>
    </form>
    
    <div class="extras">
      <?php if (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] >= MAX_LOGIN_ATTEMPTS): ?>
        <p class="lockout-message">
          <i class="fas fa-clock" style="margin-right: 8px;"></i>
          Demasiados intentos fallidos. Por favor espere <?php echo ceil((LOCKOUT_TIME - (time() - $_SESSION['last_login_attempt'])) / 60); ?> minutos.
        </p>
      <?php endif; ?>
      
      <!-- Opcional: Enlace para recuperar contraseña -->
      <!-- <p style="margin-top: 15px;">
        <a href="forgot_password.php"><i class="fas fa-key" style="margin-right: 5px;"></i>¿Olvidaste tu contraseña?</a>
      </p> -->
    </div>
  </div>

  <script>
    // Mostrar/ocultar contraseña
    document.addEventListener('DOMContentLoaded', function() {
      const passwordField = document.getElementById('password');
      const inputIcon = document.querySelector('.fa-lock').parentNode;
      
      inputIcon.addEventListener('click', function() {
        if (passwordField.type === 'password') {
          passwordField.type = 'text';
          this.innerHTML = '<i class="fas fa-unlock input-icon"></i>';
        } else {
          passwordField.type = 'password';
          this.innerHTML = '<i class="fas fa-lock input-icon"></i>';
        }
      });
    });
  </script>
</body>
</html>