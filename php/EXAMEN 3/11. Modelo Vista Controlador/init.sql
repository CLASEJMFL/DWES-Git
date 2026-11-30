CREATE DATABASE IF NOT EXISTS ejercicios
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE ejercicios;

SET NAMES utf8mb4;

-- ==========================================================
-- Ejercicios 1 y 2
-- ==========================================================
CREATE TABLE IF NOT EXISTS ARTICULO (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    fecha DATETIME NOT NULL,
    contenido TEXT NOT NULL
) CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

INSERT INTO ARTICULO (titulo, fecha, contenido) VALUES
('Bienvenidos a mi blog', '2026-11-20 10:00:00', 'Bienvenidos a mi blog personal. En este espacio compartiré experiencias, proyectos y cosas interesantes sobre tecnología y desarrollo web.'),
('Mis primeros pasos con PHP', '2026-11-21 12:30:00', 'PHP es un lenguaje de programación muy utilizado para desarrollar aplicaciones web.'),
('Aprendiendo MySQL', '2026-11-22 09:15:00', 'MySQL es un sistema gestor de bases de datos relacional.'),
('Mi experiencia con Docker', '2026-11-23 16:45:00', 'Docker permite crear contenedores para ejecutar aplicaciones en entornos aislados.'),
('El modelo vista controlador', '2026-11-24 11:00:00', 'El patrón Modelo Vista Controlador permite organizar una aplicación separando los datos, la interfaz y la lógica de control.'),
('Mi objetivo como desarrollador', '2026-11-25 18:20:00', 'Mi objetivo es seguir aprendiendo desarrollo web y mejorar mis conocimientos de PHP.');

-- ==========================================================
-- Ejercicio 3  
-- ==========================================================
CREATE TABLE IF NOT EXISTS producto (
    codigo INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL
);

INSERT INTO producto (nombre, precio, stock) VALUES
('Ratón', 15.50, 20),
('Teclado', 25.90, 15),
('Monitor', 150.00, 10),
('Auriculares', 35.00, 12),
('USB 32GB', 8.50, 30);

-- ==========================================================
-- Ejercicio 4 (alumnos, asignaturas y matrículas)
-- ==========================================================
CREATE TABLE IF NOT EXISTS alumno (
    matricula VARCHAR(20) PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    curso VARCHAR(50) NOT NULL
) CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS asignatura (
    codigo INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
) CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Tabla alumno-asignatura (con guion bajo, porque el guion no es válido en un nombre de tabla)
CREATE TABLE IF NOT EXISTS alumno_asignatura (
    matricula VARCHAR(20) NOT NULL,
    cod_asignatura INT NOT NULL,
    PRIMARY KEY (matricula, cod_asignatura),
    FOREIGN KEY (matricula) REFERENCES alumno(matricula)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (cod_asignatura) REFERENCES asignatura(codigo)
        ON DELETE CASCADE
) CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

INSERT INTO asignatura (nombre) VALUES
('Desarrollo Web en Entorno Servidor'),
('Desarrollo Web en Entorno Cliente'),
('Bases de Datos'),
('Lenguajes de Marcas');

INSERT INTO alumno (matricula, nombre, apellidos, curso) VALUES
('A001', 'Lucía', 'Pérez Gómez', '2º DAW'),
('A002', 'Mario', 'Ruiz Díaz', '2º DAW'),
('A003', 'Elena', 'Santos Mora', '1º DAW');

INSERT INTO alumno_asignatura (matricula, cod_asignatura) VALUES
('A001', 1), ('A001', 3), ('A002', 1);

-- ==========================================================
-- Ejercicio 5 (usuarios y cesta en base de datos)
-- Usa la tabla producto del Ejercicio 3
-- ==========================================================
CREATE TABLE IF NOT EXISTS usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    pass VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'cliente') NOT NULL DEFAULT 'cliente'
) CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Una fila por cada producto de la cesta de cada usuario
CREATE TABLE IF NOT EXISTS cesta (
    id_cliente INT NOT NULL,
    cod_producto INT NOT NULL,
    cantidad INT NOT NULL,
    PRIMARY KEY (id_cliente, cod_producto),
    FOREIGN KEY (id_cliente) REFERENCES usuario(id)
        ON DELETE CASCADE,
    FOREIGN KEY (cod_producto) REFERENCES producto(codigo)
        ON DELETE CASCADE
) CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

-- Contraseñas guardadas con hash (password_hash / password_verify)
-- admin / admin123      cliente / cliente123
INSERT INTO usuario (nombre, pass, rol) VALUES
('admin', '$2b$10$kAeCdufl/VGo/K652E5mYuwLJ.IJi64STtX4mK3XjxSktXM66p1Hu', 'admin'),
('cliente', '$2b$10$Yx5R1BotYPSFc5Tlw60sBObYBElqaggb8PrQFVy.rfMa8ONoHvskW', 'cliente');
