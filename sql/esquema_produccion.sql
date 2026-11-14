-- esquema_produccion.sql - Creación de tablas para hosting en producción (sin CREATE DATABASE)

-- Crear la tabla principal: reportes_agua
CREATE TABLE IF NOT EXISTS reportes_agua (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    tipo_accion ENUM('fuga', 'propuesta') NOT NULL,
    ubicacion VARCHAR(150) NOT NULL,
    detalle TEXT NOT NULL,
    estado ENUM('pendiente', 'atendido') NOT NULL DEFAULT 'pendiente',
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de administradores
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar registros de prueba iniciales
INSERT INTO reportes_agua (nombre, tipo_accion, ubicacion, detalle, estado) VALUES
('Juan Pérez', 'fuga', 'Baños del segundo piso', 'Fuga de agua constante en el inodoro del segundo piso, se desborda constantemente.', 'pendiente'),
('María López', 'propuesta', 'Patios del plantel', 'Propongo instalar sensores de movimiento en los lavabos para que el agua se corte automáticamente cuando no haya nadie.', 'atendido'),
('Carlos Ruiz', 'fuga', 'Cafetería', 'La llave de la pileta de la cafetería está rota y gotea constantemente.', 'pendiente');
