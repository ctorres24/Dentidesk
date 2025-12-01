<?php
require_once '../controllers/AuthController.php';

$controller = new AuthController();

$accion = $_GET['accion'] ?? $_POST['accion'] ?? null;

if (!$accion) {
    $data = json_decode(file_get_contents('php://input'), true);
    $accion = $data['accion'] ?? null;
}

switch ($accion) {
    case 'login':
        $controller->login();
        break;
    
    case 'logout':
        $controller->logout();
        break;
    
    case 'verificar':
        $controller->verificarSesion();
        break;
    
    default:
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
        break;
}
?>
