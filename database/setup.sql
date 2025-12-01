-- Crear base de datos
CREATE DATABASE IF NOT EXISTS finanzas;
USE finanzas;


-- Crear tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Insertar usuario de prueba (contraseña: admin123)
INSERT INTO usuarios (username, password, nombre, email) VALUES
('admin', md5('admin123'), 'Administrador', 'admin@finance.com');


-- Tabla de transacciones
CREATE TABLE IF NOT EXISTS transacciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('ingreso', 'egreso') NOT NULL,
    monto DECIMAL(10, 2) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    mes INT NOT NULL,
    anio INT NOT NULL,
    INDEX idx_fecha (fecha),
    INDEX idx_mes_anio (mes, anio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Insertar datos de ejemplo (opcional)
INSERT INTO transacciones (tipo, monto, descripcion, mes, anio) VALUES
('ingreso', 5000.00, 'Salario', MONTH(NOW()), YEAR(NOW())),
('egreso', 800.00, 'Renta', MONTH(NOW()), YEAR(NOW())),
('egreso', 300.00, 'Supermercado', MONTH(NOW()), YEAR(NOW())),
('ingreso', 500.00, 'Freelance', MONTH(NOW()), YEAR(NOW()));
