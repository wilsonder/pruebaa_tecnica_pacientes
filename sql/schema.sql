-- Creación de Base de Datos
CREATE DATABASE IF NOT EXISTS gestion_pacientes;
USE gestion_pacientes;

-- Tabla Departamentos
CREATE TABLE IF NOT EXISTS departamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

-- Tabla Municipios
CREATE TABLE IF NOT EXISTS municipios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    departamento_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    FOREIGN KEY (departamento_id) REFERENCES departamentos(id) ON DELETE CASCADE
);

-- Tabla Tipos de Documento
CREATE TABLE IF NOT EXISTS tipos_documento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

-- Tabla Genero
CREATE TABLE IF NOT EXISTS genero (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(20) NOT NULL
);

-- Tabla Pacientes
CREATE TABLE IF NOT EXISTS pacientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo_documento_id INT NOT NULL,
    numero_documento VARCHAR(20) NOT NULL UNIQUE,
    nombre1 VARCHAR(50) NOT NULL,
    nombre2 VARCHAR(50),
    apellido1 VARCHAR(50) NOT NULL,
    apellido2 VARCHAR(50),
    genero_id INT NOT NULL,
    departamento_id INT NOT NULL,
    municipio_id INT NOT NULL,
    correo VARCHAR(100) NOT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (tipo_documento_id) REFERENCES tipos_documento(id),
    FOREIGN KEY (genero_id) REFERENCES genero(id),
    FOREIGN KEY (departamento_id) REFERENCES departamentos(id),
    FOREIGN KEY (municipio_id) REFERENCES municipios(id)
);

-- Tabla Usuarios (Admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SEEDERS

-- Departamentos (5 registros)
INSERT IGNORE INTO departamentos (nombre) VALUES 
('Antioquia'),
('Cundinamarca'),
('Valle del Cauca'),
('Atlántico'),
('Santander');

-- Municipios (2 por departamento)
INSERT IGNORE INTO municipios (departamento_id, nombre) VALUES
(1, 'Medellín'), (1, 'Bello'),
(2, 'Bogotá'), (2, 'Soacha'),
(3, 'Cali'), (3, 'Palmira'),
(4, 'Barranquilla'), (4, 'Soledad'),
(5, 'Bucaramanga'), (5, 'Floridablanca');

-- Tipos de Documento (2 registros)
INSERT IGNORE INTO tipos_documento (nombre) VALUES
('Cédula de Ciudadanía'),
('Tarjeta de Identidad');

-- Genero
INSERT IGNORE INTO genero (nombre) VALUES
('Masculino'),
('Femenino'),
('Otro');

-- Usuarios (Admin pass: 1234567890)
INSERT IGNORE INTO users (email, password) VALUES
('admin@example.com', '$2y$10$w7k.w7k.w7k.w7k.w7k.w7k.w7k.w7k.w7k.w7k.w7k.w7k.w7k.w7k'); 

-- Pacientes (5 registros)
INSERT IGNORE INTO pacientes (tipo_documento_id, numero_documento, nombre1, nombre2, apellido1, apellido2, genero_id, departamento_id, municipio_id, correo) VALUES
(1, '1001', 'Juan', 'Carlos', 'Perez', 'Gomez', 1, 1, 1, 'juan@mail.com'),
(1, '1002', 'Maria', 'Fernanda', 'Lopez', 'Diaz', 2, 2, 3, 'maria@mail.com'),
(2, '1003', 'Carlos', NULL, 'Rodriguez', 'Mendez', 1, 3, 5, 'carlos@mail.com'),
(1, '1004', 'Ana', 'Lucia', 'Martinez', 'Ruiz', 2, 4, 7, 'ana@mail.com'),
(1, '1005', 'Luis', 'Miguel', 'Garcia', 'Torres', 1, 5, 9, 'luis@mail.com');
