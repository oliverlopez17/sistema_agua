-- migracion_estado.sql - Agrega la columna estado a reportes_agua en una BD ya existente
-- Usar con la pestaña Importar en phpMyAdmin.
USE db_agua_paec;
ALTER TABLE reportes_agua
ADD COLUMN estado ENUM('pendiente', 'atendido') NOT NULL DEFAULT 'pendiente';
