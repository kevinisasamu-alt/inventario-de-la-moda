<?php
require_once 'database.php';
require_once 'config.php';

class Auth {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function login($email, $password) {
        // Verificar intentos fallidos
        if (isset($_SESSION['login_attempts']) && 
            $_SESSION['login_attempts'] >= MAX_LOGIN_ATTEMPTS && 
            time() - $_SESSION['last_login_attempt'] < LOCKOUT_TIME) {
            return ['success' => false, 'message' => 'Demasiados intentos fallidos. Por favor espere 5 minutos.'];
        }
        
        // Buscar usuario por email
        $sql = "SELECT u.*, r.nombre as rol FROM usuarios u 
                JOIN roles r ON u.id_role = r.id 
                WHERE u.Correo = ? LIMIT 1";
        $result = $this->db->executeQuery($sql, [$email], 's');
        
        if ($result->num_rows === 0) {
            $this->recordFailedAttempt();
            return ['success' => false, 'message' => 'Credenciales incorrectas'];
        }
        
        $user = $result->fetch_assoc();
        
        // Verificar contraseña
        if (password_verify($password, $user['contrasenia'])) {
            // Restablecer intentos fallidos
            unset($_SESSION['login_attempts']);
            unset($_SESSION['last_login_attempt']);
            
            // Establecer sesión
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nombre'] = $user['nombre'];
            $_SESSION['usuario_rol'] = $user['rol'];
            $_SESSION['usuario_rol_id'] = $user['id_role'];
            
            return ['success' => true, 'redirect' => DASHBOARD_URL];
        } else {
            $this->recordFailedAttempt();
            return ['success' => false, 'message' => 'Credenciales incorrectas'];
        }
    }
    
    private function recordFailedAttempt() {
        if (!isset($_SESSION['login_attempts'])) {
            $_SESSION['login_attempts'] = 1;
        } else {
            $_SESSION['login_attempts']++;
        }
        $_SESSION['last_login_attempt'] = time();
    }
    
    public function logout() {
        // Destruir todas las variables de sesión
        $_SESSION = array();
        
        // Borrar la cookie de sesión
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Destruir la sesión
        session_destroy();
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['usuario_id']);
    }
    
    public function checkRoleAccess($requiredRole) {
        if (!isset($_SESSION['usuario_rol_id']) || $_SESSION['usuario_rol_id'] > $requiredRole) {
            header('Location: ' . DASHBOARD_URL);
            exit();
        }
    }
    
    public function registerUser($name, $email, $password, $role) {
        // Verificar si el usuario ya existe
        $sql = "SELECT id FROM usuarios WHERE Correo = ?";
        $result = $this->db->executeQuery($sql, [$email], 's');
        
        if ($result->num_rows > 0) {
            return ['success' => false, 'message' => 'El correo electrónico ya está registrado'];
        }
        
        // Hash de la contraseña
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        
        // Insertar nuevo usuario
        $sql = "INSERT INTO usuarios (nombre, Correo, contrasenia, id_role) VALUES (?, ?, ?, ?)";
        $this->db->executeQuery($sql, [$name, $email, $hashedPassword, $role], 'sssi');
        
        return ['success' => true, 'message' => 'Usuario registrado exitosamente'];
    }
}

// Crear instancia global de autenticación
$auth = new Auth($db);
?>