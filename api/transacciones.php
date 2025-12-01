<?php
require_once '../controllers/TransaccionController.php';

$controller = new TransaccionController();

// Obtener acción desde GET, POST o JSON body
$accion = $_GET['accion'] ?? $_POST['accion'] ?? null;

if (!$accion) {
    $data = json_decode(file_get_contents('php://input'), true);
    $accion = $data['accion'] ?? null;
}

switch ($accion) {
    case 'listar':
        $controller->listar();
        break;
    
    case 'crear':
        $controller->crear();
        break;
    
    case 'eliminar':
        $controller->eliminar();
        break;
        
    case 'resumen':
        $controller->resumen();
        break;
    
    default:
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Acción no válida o no especificada']);
        break;
}
?>
