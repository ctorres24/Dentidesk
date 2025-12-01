<?php
require_once '../models/Usuario.php';
require_once '../config/database.php';

class UsuarioController {
    private $model;
    
    public function __construct() {
        $conn = getConnection();
        $this->model = new Usuario($conn);
    }
    
    public function listar() {
        try {
            $usuarios = $this->model->listar();
            $this->responderJSON(['success' => true, 'data' => $usuarios]);
        } catch (Exception $e) {
            $this->responderJSON(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    public function crear() {
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['username']) || !isset($data['password']) || !isset($data['nombre']) || !isset($data['email'])) {
                $this->responderJSON(['success' => false, 'message' => 'Datos incompletos'], 400);
                return;
            }
            
            $id = $this->model->registrar(
                $data['username'],
                $data['password'],
                $data['nombre'],
                $data['email']
            );
            
            $this->responderJSON([
                'success' => true,
                'message' => 'Usuario creado correctamente',
                'id' => $id
            ]);
        } catch (Exception $e) {
            $this->responderJSON(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }
    
    public function eliminar() {
        try {
            $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
            $this->model->eliminar($id);
            $this->responderJSON(['success' => true, 'message' => 'Usuario eliminado']);
        } catch (Exception $e) {
            $this->responderJSON(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }
    
    private function responderJSON($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
?>
