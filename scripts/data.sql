-- Crear la base de datos
CREATE DATABASE gestion_estudiantes
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE gestion_estudiantes;

-- Crear un usuario específico para la aplicación
CREATE USER 'app_estudiantes'@'localhost'
IDENTIFIED BY 'ClaveApp2026@';

-- Conceder permisos sobre la base de datos
GRANT SELECT ON gestion_estudiantes.* 
TO 'app_estudiantes'@'localhost';


-- Tabla de usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('estudiante', 'profesor') NOT NULL,
    activo BOOLEAN NOT NULL DEFAULT TRUE
);


-- Tabla de módulos
CREATE TABLE modulos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE
);


-- Tabla de notas
CREATE TABLE notas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT NOT NULL,
    modulo_id INT NOT NULL,
    nota DECIMAL(4,2) NOT NULL,

    FOREIGN KEY (estudiante_id) REFERENCES usuarios(id),
    FOREIGN KEY (modulo_id) REFERENCES modulos(id),

    UNIQUE (estudiante_id, modulo_id)
);


-- Insertar usuarios
-- contraseña es 'abc123.' encriptada con bcrypt
INSERT INTO usuarios (nombre, apellidos, email, password, rol, activo)
VALUES
('Ana', 'García López', 'ana@centro.test', '$2y$10$aE6o.NeRKUBcb0A.RIzaU.aXMW1lTmltrLNznF8Ufam3tzJUBw1PO', 'estudiante', TRUE),
('Luis', 'Martínez Pérez', 'luis@centro.test', '$2y$10$aE6o.NeRKUBcb0A.RIzaU.aXMW1lTmltrLNznF8Ufam3tzJUBw1PO', 'estudiante', TRUE),
('Marta', 'Fernández Díaz', 'marta@centro.test', '$2y$10$aE6o.NeRKUBcb0A.RIzaU.aXMW1lTmltrLNznF8Ufam3tzJUBw1PO', 'estudiante', FALSE),
('Pedro', 'Sanz Castro', 'pedro@centro.test', '$2y$10$aE6o.NeRKUBcb0A.RIzaU.aXMW1lTmltrLNznF8Ufam3tzJUBw1PO', 'estudiante', TRUE),
('Elena', 'Rodríguez Vidal', 'elena@centro.test', '$2y$10$aE6o.NeRKUBcb0A.RIzaU.aXMW1lTmltrLNznF8Ufam3tzJUBw1PO', 'profesor', TRUE);


-- Insertar módulos
INSERT INTO modulos (nombre)
VALUES
('Desarrollo web en entorno servidor'),
('Despliegue de aplicaciones web'),
('Diseño de interfaces web');


-- Insertar notas
INSERT INTO notas (estudiante_id, modulo_id, nota)
VALUES
(1, 1, 8.50),
(1, 2, 7.00),
(1, 3, 9.00),
(2, 1, 6.50),
(2, 2, 8.00),
(4, 1, 5.50);
-------------------------------------------------
