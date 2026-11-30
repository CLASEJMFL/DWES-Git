USE ejercicios;
SET NAMES utf8mb4;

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
