<?php
class Transaccion {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Obtener todas las transacciones del mes actual
    public function obtenerPorMes($mes, $anio) {
        $sql = "SELECT id, tipo, monto, descripcion, fecha 
                FROM transacciones 
                WHERE mes = ? AND anio = ? 
                ORDER BY fecha DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $mes, $anio);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $transacciones = [];
        while ($row = $result->fetch_assoc()) {
            $transacciones[] = $row;
        }
        
        $stmt->close();
        return $transacciones;
    }
    
    // Crear nueva transacción
    public function crear($tipo, $monto, $descripcion, $mes, $anio) {
        // Validaciones
        if (!in_array($tipo, ['ingreso', 'egreso'])) {
            throw new Exception('Tipo de transacción inválido');
        }
        
        if ($monto <= 0) {
            throw new Exception('El monto debe ser mayor a cero');
        }
        
        if (empty(trim($descripcion))) {
            throw new Exception('La descripción es requerida');
        }
        
        $sql = "INSERT INTO transacciones (tipo, monto, descripcion, mes, anio) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sdsii", $tipo, $monto, $descripcion, $mes, $anio);
        
        if ($stmt->execute()) {
            $id = $this->conn->insert_id;
            $stmt->close();
            return $id;
        }
        
        $stmt->close();
        throw new Exception('Error al guardar la transacción');
    }
    
    // Eliminar transacción
    public function eliminar($id) {
        if ($id <= 0) {
            throw new Exception('ID inválido');
        }
        
        $sql = "DELETE FROM transacciones WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $affected = $stmt->affected_rows;
            $stmt->close();
            
            if ($affected > 0) {
                return true;
            }
            throw new Exception('Transacción no encontrada');
        }
        
        $stmt->close();
        throw new Exception('Error al eliminar');
    }
    
    // Obtener resumen del mes
    public function obtenerResumen($mes, $anio) {
        $sql = "SELECT 
                    SUM(CASE WHEN tipo = 'ingreso' THEN monto ELSE 0 END) as total_ingresos,
                    SUM(CASE WHEN tipo = 'egreso' THEN monto ELSE 0 END) as total_egresos
                FROM transacciones 
                WHERE mes = ? AND anio = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $mes, $anio);
        $stmt->execute();
        $result = $stmt->get_result();
        $totales = $result->fetch_assoc();
        
        $ingresos = floatval($totales['total_ingresos']);
        $egresos = floatval($totales['total_egresos']);
        
        $stmt->close();
        
        return [
            'ingresos' => $ingresos,
            'egresos' => $egresos,
            'ganancias' => $ingresos - $egresos
        ];
    }
}
?>
