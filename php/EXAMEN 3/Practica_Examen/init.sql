-- Base de datos única utilizada por src/conexion.php.
-- No modificar compose.yaml, Dockerfile ni src/conexion.php.
CREATE DATABASE IF NOT EXISTS ejercicios
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ejercicios;
SET NAMES utf8mb4;



-- EJERCICIO 1: alumnos (máximo 10 registros iniciales)
CREATE TABLE IF NOT EXISTS alumnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    calificacion DECIMAL(4,2) NOT NULL
);
INSERT INTO alumnos (nombre, calificacion)
SELECT datos.nombre, datos.calificacion
FROM (
    SELECT 'Ana' nombre, 8.50 calificacion UNION ALL
    SELECT 'Luis', 6.70 UNION ALL SELECT 'Marta', 9.20 UNION ALL
    SELECT 'Pedro', 5.50 UNION ALL SELECT 'Lucia', 7.80 UNION ALL
    SELECT 'Carlos', 4.50 UNION ALL SELECT 'Sofia', 9.80 UNION ALL
    SELECT 'David', 6.20 UNION ALL SELECT 'Elena', 8.10 UNION ALL
    SELECT 'Pablo', 7.00
) AS datos
WHERE NOT EXISTS (SELECT 1 FROM alumnos);



-- EJERCICIO 2: pizzería
CREATE TABLE IF NOT EXISTS pizzas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    ingredientes VARCHAR(255) NOT NULL,
    precio DECIMAL(6,2) NOT NULL
);
INSERT INTO pizzas (nombre, ingredientes, precio)
SELECT 'Margarita', 'Tomate, mozzarella y albahaca', 8.50
WHERE NOT EXISTS (SELECT 1 FROM pizzas);
INSERT INTO pizzas (nombre, ingredientes, precio)
SELECT 'Cuatro quesos', 'Mozzarella, gorgonzola, parmesano y cheddar', 10.50
WHERE NOT EXISTS (SELECT 1 FROM pizzas WHERE nombre='Cuatro quesos');



-- EJERCICIO 3: productos REST
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    precio DECIMAL(8,2) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    proveedor VARCHAR(100) NOT NULL
);
INSERT INTO productos (nombre, precio, categoria, proveedor)
SELECT 'Teclado', 25.00, 'Informatica', 'Logitech'
WHERE NOT EXISTS (SELECT 1 FROM productos);
INSERT INTO productos (nombre, precio, categoria, proveedor)
SELECT 'Ratón', 15.00, 'Informatica', 'Logitech'
WHERE NOT EXISTS (SELECT 1 FROM productos WHERE nombre='Ratón');
INSERT INTO productos (nombre, precio, categoria, proveedor)
SELECT 'Monitor', 180.00, 'Informatica', 'Samsung'
WHERE NOT EXISTS (SELECT 1 FROM productos WHERE nombre='Monitor');



-- EJERCICIO 4: clientes (para resolver)
CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    productos_comprados INT NOT NULL DEFAULT 0
);
INSERT INTO clientes (nombre, apellidos, productos_comprados)
SELECT 'Alba', 'Ruiz', 14 WHERE NOT EXISTS (SELECT 1 FROM clientes);
INSERT INTO clientes (nombre, apellidos, productos_comprados)
SELECT 'Mario', 'Lopez', 7 WHERE NOT EXISTS (SELECT 1 FROM clientes WHERE nombre='Mario');



-- EJERCICIO 5: videojuegos (para resolver)
CREATE TABLE IF NOT EXISTS videojuegos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    plataforma VARCHAR(100) NOT NULL,
    genero VARCHAR(100) NOT NULL,
    precio DECIMAL(6,2) NOT NULL
);

INSERT INTO videojuegos (nombre, plataforma, genero, precio)
SELECT 'Minecraft', 'PC', 'Sandbox', 19.99
WHERE NOT EXISTS (SELECT 1 FROM videojuegos);
INSERT INTO videojuegos (nombre, plataforma, genero, precio)
SELECT 'Mario Kart 8', 'Switch', 'Carreras', 49.99
WHERE NOT EXISTS (SELECT 1 FROM videojuegos WHERE nombre='Mario Kart 8');



-- EJERCICIO 6: libros (para resolver)
CREATE TABLE IF NOT EXISTS libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    precio DECIMAL(6,2) NOT NULL
);
INSERT INTO libros (titulo, autor, categoria, precio)
SELECT 'El principito', 'Antoine de Saint-Exupery', 'Narrativa', 12.50
WHERE NOT EXISTS (SELECT 1 FROM libros);
INSERT INTO libros (titulo, autor, categoria, precio)
SELECT 'La sombra del viento', 'Carlos Ruiz Zafon', 'Novela', 18.00
WHERE NOT EXISTS (SELECT 1 FROM libros WHERE titulo='La sombra del viento');
