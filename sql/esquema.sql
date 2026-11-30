-- esquema.sql - Creación de la base de datos y la tabla
-- Proyecto: Sistema Web PAEC - Agua (COBAO Plantel 11 Ejutla)
-- Materia:  TIC's - Quinto semestre, 2026-B
-- Autores:  Jordan Pacheco García, Oliver Martínez López, Francisco Río Rodríguez,
--           Santiago Neftalí Vázquez Aquino, Lisbeth Jazmín Cruz Santiago,
--           Mauro Alejandro Cruz Carmona
-- Fecha:    12/11/2026
-- Uso: importar en phpMyAdmin (pestaña Importar) o ejecutar en MySQL.
-- Ojo: si se ejecuta dos veces, los 3 registros de prueba se duplican.

-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS db_agua_paec
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Usar la base de datos
USE db_agua_paec;

-- Crear la tabla principal: reportes_agua
-- tipo_accion es ENUM para que MySQL rechace cualquier valor distinto de fuga/propuesta.
-- fecha se llena sola con la hora del servidor al insertar.
CREATE TABLE IF NOT EXISTS reportes_agua (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    tipo_accion ENUM('fuga', 'propuesta') NOT NULL,
    ubicacion VARCHAR(150) NOT NULL,
    detalle TEXT NOT NULL,
    estado ENUM('pendiente', 'atendido') NOT NULL DEFAULT 'pendiente',
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de administradores (quienes pueden ver la tabla de reportes).
-- Guarda un HASH de la contraseña (nunca la contraseña). El primer admin se crea en crear_admin.php.
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar 3 registros de prueba
INSERT INTO reportes_agua (nombre, tipo_accion, ubicacion, detalle) VALUES
('Juan Pérez', 'fuga', 'Baños del segundo piso', 'Fuga de agua constante en el inodoro del segundo piso, se desborda constantemente.'),
('María López', 'propuesta', 'Patios del plantel', 'Propongo instalar sensores de movimiento en los lavabos para que el agua se corte automáticamente cuando no haya nadie.'),
('Carlos Ruiz', 'fuga', 'Cafetería', 'La llave de la pileta de la cafetería está rota y gotea constantemente.');