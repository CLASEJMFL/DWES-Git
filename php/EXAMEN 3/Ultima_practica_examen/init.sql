-- Base de datos única utilizada por src/conexion.php.
-- No modificar compose.yaml, Dockerfile ni src/conexion.php.
CREATE DATABASE IF NOT EXISTS ejercicios
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ejercicios;
SET NAMES utf8mb4;

-- Todos los datos si quereis crear una tabla nueva o meter datos hacerlo de la siguiente forma lo de arriba no hace falta tocarlo:

CREATE TABLE IF NOT EXISTS alumnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    nota DECIMAL(4,2) NOT NULL,
    modulo VARCHAR(50) NOT NULL,
    grupo VARCHAR(10) NOT NULL
);

INSERT INTO alumnos (nombre, nota, modulo, grupo) VALUES
('Alumno 1', 1, 'PHP', 'A'),
('Alumno 2', 2, 'Java', 'A'),
('Alumno 3', 3, 'HTML', 'A'),
('Alumno 4', 4, 'CSS', 'A'),
('Alumno 5', 5, 'PHP', 'B'),
('Alumno 6', 6, 'Java', 'B'),
('Alumno 7', 7, 'HTML', 'B'),
('Alumno 8', 8, 'CSS', 'B'),
('Alumno 9', 9, 'PHP', 'A'),
('Alumno 10', 10, 'Java', 'B');
