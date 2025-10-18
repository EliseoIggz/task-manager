-- Base de datos para Sistema de Gestión de Tareas
-- Crear base de datos
CREATE DATABASE IF NOT EXISTS task_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE task_manager;

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de tareas
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    fecha_inicio DATETIME NOT NULL,
    fecha_fin DATETIME NOT NULL,
    completada TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Limpiar datos existentes (deshabilitando temporalmente foreign keys)
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE tasks;
TRUNCATE TABLE users;
SET FOREIGN_KEY_CHECKS = 1;

-- Resetear AUTO_INCREMENT para asegurar que el admin sea ID 1
ALTER TABLE users AUTO_INCREMENT = 1;

-- Insertar usuario administrador por defecto (password: admin123)
-- Hash generado con: password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO users (email, password, nombre, apellidos) 
VALUES ('admin@taskmanager.com', '$2y$10$xHnG430W6Oii.KBaPfpmxe9P3PFau9pfA.Epusy9cW8tBp0eVeoKi', 'Administrador', 'Sistema');

-- Insertar algunas tareas de ejemplo
INSERT INTO tasks (user_id, nombre, descripcion, fecha_inicio, fecha_fin, completada) VALUES
(1, 'Configurar proyecto', 'Configurar el entorno de desarrollo para el nuevo proyecto', '2025-10-17 09:00:00', '2025-10-17 17:00:00', 1),
(1, 'Revisar documentación', 'Revisar y actualizar la documentación del sistema', '2025-10-18 10:00:00', '2025-10-18 12:00:00', 0),
(1, 'Reunión con equipo', 'Planificar sprint de desarrollo', '2025-10-19 15:00:00', '2025-10-19 16:30:00', 0);

