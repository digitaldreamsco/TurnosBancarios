-- Script para crear la base de datos MySQL para Turnos Bancarios
CREATE DATABASE IF NOT EXISTS turnos_bancarios 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci;

-- Crear usuario si es necesario (opcional)
-- CREATE USER 'turnos_user'@'localhost' IDENTIFIED BY 'password';
-- GRANT ALL PRIVILEGES ON turnos_bancarios.* TO 'turnos_user'@'localhost';
-- FLUSH PRIVILEGES;

USE turnos_bancarios;

-- Verificar que la base de datos se creó correctamente
SELECT 'Base de datos turnos_bancarios creada exitosamente!' as mensaje;
