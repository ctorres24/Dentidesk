<?php
class Usuario {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function login($username, $password) {
        $sql = "SELECT id, username, password, nombre, email FROM usuarios WHERE username = ? and MD5(?) LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $stmt->close();
            throw new Exception('Usuario no encontrado');
        }
        
        $user = $result->fetch_assoc();
        $stmt->close();
        
       
        
        return [
            'id' => $user['id'],
            'username' => $user['username'],
            'nombre' => $user['nombre'],
            'email' => $user['email']
        ];
    }
    
    public function registrar($username, $password, $nombre, $email) {
        if (empty($username) || empty($password) || empty($nombre) || empty($email)) {
            throw new Exception('Todos los campos son requeridos');
        }
        
        if (strlen($password) < 6) {
            throw new Exception('La contraseña debe tener al menos 6 caracteres');
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Email inválido');
        }
        
        $sql = "SELECT id FROM usuarios WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $stmt->close();
            throw new Exception('El usuario o email ya existe');
        }
        $stmt->close();
                
        $sql = "INSERT INTO usuarios (username, password, nombre, email) VALUES (?, MD5(?), ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $username, $password, $nombre, $email);
        
        if ($stmt->execute()) {
            $id = $this->conn->insert_id;
            $stmt->close();
            return $id;
        }
        
        $stmt->close();
        throw new Exception('Error al registrar usuario');
    }
    
    public function listar() {
        $sql = "SELECT id, username, nombre, email, fecha_creacion FROM usuarios ORDER BY fecha_creacion DESC";
        $result = $this->conn->query($sql);
        
        $usuarios = [];
        while ($row = $result->fetch_assoc()) {
            $usuarios[] = $row;
        }
        
        return $usuarios;
    }
    
    public function eliminar($id) {
        if ($id <= 0) {
            throw new Exception('ID inválido');
        }
        
        $sql = "DELETE FROM usuarios WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $affected = $stmt->affected_rows;
            $stmt->close();
            
            if ($affected > 0) {
                return true;
            }
            throw new Exception('Usuario no encontrado');
        }
        
        $stmt->close();
        throw new Exception('Error al eliminar');
    }
}
?>
