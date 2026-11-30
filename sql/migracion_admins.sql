-- migracion_admins.sql - Agrega la tabla admins a una base db_agua_paec que ya existe
-- (no toca ni duplica los reportes). Usar con Importar en phpMyAdmin.
-- Guarda un HASH de la contraseña (nunca la contraseña). El primer admin se crea en crear_admin.php.
USE db_agua_paec;
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
