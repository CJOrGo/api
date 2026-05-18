CREATE DATABASE IF NOT EXISTS agenda_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE agenda_db;

-- 2. Tabla de Usuarios
-- Esta tabla gestionará las credenciales y el token propietario
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_de_usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Aquí guardaremos el hash generado por password_hash()
    foto VARCHAR(255) DEFAULT NULL,
    token VARCHAR(255) DEFAULT NULL,
    token_expiracion DATETIME DEFAULT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Tabla de Contactos
-- Cada contacto está amarrado a un usuario mediante usuario_id
CREATE TABLE IF NOT EXISTS contactos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) DEFAULT NULL,
    telefono VARCHAR(20) NOT NULL,
    email VARCHAR(120) DEFAULT NULL,
    direccion VARCHAR(255) DEFAULT NULL,
    notas TEXT DEFAULT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    -- Relación: Si se borra un usuario, se borran sus contactos (ON DELETE CASCADE)
    CONSTRAINT fk_contacto_usuario 
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) 
    ON DELETE CASCADE 
    ON UPDATE CASCADE
) ENGINE=InnoDB;