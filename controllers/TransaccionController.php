<?php
require_once '../models/Transaccion.php';
require_once '../config/database.php';

class TransaccionController {
    private $model;
    private $mesActual;
    private $anioActual;
    
    public function __construct() {
        $conn = getConnection();
        $this->model = new Transaccion($conn);
        $this->mesActual = date('n');
        $this->anioActual = date('Y');
    }
    
    // Listar transacciones
    public function listar() {
        try {
            $transacciones = $this->model->obtenerPorMes($this->mesActual, $this->anioActual);
            $this->responderJSON(['success' => true, 'data' => $transacciones]);
        } catch (Exception $e) {
            $this->responderJSON(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
    // Crear transacción
    public function crear() {
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['tipo']) || !isset($data['monto']) || !isset($data['descripcion'])) {
                $this->responderJSON(['success' => false, 'message' => 'Datos incompletos'], 400);
                return;
            }
            
            $id = $this->model->crear(
                $data['tipo'],
                floatval($data['monto']),
                trim($data['descripcion']),
                $this->mesActual,
                $this->anioActual
            );
            
            $this->responderJSON([
                'success' => true,
                'message' => 'Transacción agregada correctamente',
                'id' => $id
            ]);
        } catch (Exception $e) {
            $this->responderJSON(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }
    
    // Eliminar transacción
    public function eliminar() {
        try {
            $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
            $this->model->eliminar($id);
            $this->responderJSON(['success' => true, 'message' => 'Transacción eliminada']);
        } catch (Exception $e) {
            $this->responderJSON(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }
    
    // Obtener resumen
    public function resumen() {
        try {
            $resumen = $this->model->obtenerResumen($this->mesActual, $this->anioActual);
            $this->responderJSON(['success' => true, 'data' => $resumen]);
        } catch (Exception $e) {
            $this->responderJSON(['success' => false, 'message' => $e->getMessage()], 500);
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
