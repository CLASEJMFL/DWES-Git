-- Base de datos del ejercicio 1: una sola tabla y diez filas de ejemplo.
CREATE DATABASE IF NOT EXISTS acceso CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE acceso;
CREATE TABLE IF NOT EXISTS alumno (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  calificacion DECIMAL(4,2) NOT NULL
);
INSERT INTO alumno (nombre, calificacion) VALUES
('Ana',8.50),('Luis',6.70),('Marta',9.20),('Pedro',5.50),('Lucia',7.80),
('Carlos',4.50),('Sofia',9.80),('David',6.20),('Elena',8.10),('Pablo',7.00);

-- Base de datos del ejercicio 2: modelo MVC sencillo de pizzería.
CREATE DATABASE IF NOT EXISTS mvc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mvc;
CREATE TABLE IF NOT EXISTS pizza (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  ingredientes VARCHAR(255) NOT NULL,
  precio DECIMAL(7,2) NOT NULL
);
INSERT INTO pizza (nombre, ingredientes, precio) VALUES
('Margarita','Tomate, mozzarella y albahaca',8.50),
('Cuatro quesos','Mozzarella, gorgonzola, parmesano y cheddar',10.50);

-- Base de datos de servicios: productos y el ejercicio de alumnos/asignaturas.
CREATE DATABASE IF NOT EXISTS servicios CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE servicios;
CREATE TABLE IF NOT EXISTS producto (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  precio DECIMAL(8,2) NOT NULL,
  imagen_url VARCHAR(255) NOT NULL DEFAULT '',
  categoria VARCHAR(80) NOT NULL,
  proveedor VARCHAR(100) NOT NULL
);
INSERT INTO producto (nombre,precio,imagen_url,categoria,proveedor) VALUES
('Teclado',25.00,'https://example.com/teclado.jpg','Informatica','Logitech'),
('Ratón',15.00,'https://example.com/raton.jpg','Informatica','Logitech'),
('Monitor',180.00,'https://example.com/monitor.jpg','Informatica','Samsung');

CREATE TABLE IF NOT EXISTS alumno (
  matricula VARCHAR(20) PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL,
  apellidos VARCHAR(120) NOT NULL,
  curso VARCHAR(40) NOT NULL
);
CREATE TABLE IF NOT EXISTS asignatura (
  codigo INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL
);
CREATE TABLE IF NOT EXISTS alumno_asignatura (
  matricula VARCHAR(20) NOT NULL,
  codigo_asignatura INT NOT NULL,
  PRIMARY KEY (matricula,codigo_asignatura),
  FOREIGN KEY (matricula) REFERENCES alumno(matricula) ON DELETE CASCADE,
  FOREIGN KEY (codigo_asignatura) REFERENCES asignatura(codigo) ON DELETE CASCADE
);
INSERT INTO alumno (matricula,nombre,apellidos,curso) VALUES
('A001','Alba','Ruiz Perez','1DAW'),
('A002','Mario','Lopez Garcia','2DAW');
INSERT INTO asignatura (nombre) VALUES ('Desarrollo web en entorno servidor'),('Bases de datos');
INSERT INTO alumno_asignatura (matricula,codigo_asignatura) VALUES ('A001',1),('A002',2);
