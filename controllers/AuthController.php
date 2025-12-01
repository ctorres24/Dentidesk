<?php
require_once '../models/Usuario.php';
require_once '../config/database.php';

class AuthController {
    private $model;
    
    public function __construct() {
        $conn = getConnection();
        $this->model = new Usuario($conn);
    }
    
    // Login
    public function login() {
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['username']) || !isset($data['password'])) {
                $this->responderJSON(['success' => false, 'message' => 'Usuario y contraseña requeridos'], 400);
                return;
            }
            
            $user = $this->model->login($data['username'], $data['password']);
            
            // Iniciar sesión
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nombre'] = $user['nombre'];
            $_SESSION['logged_in'] = true;
            
            $this->responderJSON([
                'success' => true,
                'message' => 'Login exitoso',
                'user' => $user
            ]);
        } catch (Exception $e) {
            $this->responderJSON(['success' => false, 'message' => $e->getMessage()], 401);
        }
    }
    
    // Logout
    public function logout() {
        session_start();
        session_destroy();
        $this->responderJSON(['success' => true, 'message' => 'Sesión cerrada']);
    }
    
    // Verificar sesión
    public function verificarSesion() {
        session_start();
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
            $this->responderJSON([
                'success' => true,
                'logged_in' => true,
                'user' => [
                    'id' => $_SESSION['user_id'],
                    'username' => $_SESSION['username'],
                    'nombre' => $_SESSION['nombre']
                ]
            ]);
        } else {
            $this->responderJSON(['success' => false, 'logged_in' => false], 401);
        }
    }
    
    // Responder con JSON
    private function responderJSON($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
?>
