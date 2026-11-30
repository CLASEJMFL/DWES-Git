# Ejercicio 4 – Alumnos y asignaturas (MVC)

Aplicación en PHP siguiendo el patrón Modelo-Vista-Controlador.
Se abre en `http://localhost:8080/Ejercicio4/`.

## Estructura

```
Ejercicio4/
  index.php          -> redirige a Controller/index.php
  Model/             -> Alumno.php, Asignatura.php, Matricula.php
  View/              -> vistas (*_view.php) y mensajes.php
  Controller/        -> controladores
```

Los modelos usan la conexión PDO de `src/conexion.php` (`$CONEXION`).

## Base de datos

Las tablas se crean en `init.sql` (base de datos `ejercicios`):

- `alumno (matricula, nombre, apellidos, curso)`
- `asignatura (codigo AUTO_INCREMENT, nombre)`
- `alumno_asignatura (matricula, cod_asignatura)`: relación entre alumnos y asignaturas,
  con claves foráneas y `ON DELETE CASCADE`.

## Funcionalidades

- Listado de alumnos con botones **Añadir Alumno**, **Asignaturas**, **Detalles** y **Borrar**.
- Alta de alumno (no permite repetir matrícula).
- Listado de asignaturas con alta y eliminación.
- Detalles del alumno: asignaturas matriculadas con botón **Desmatricular** y un
  desplegable con las asignaturas disponibles para **Matricular**.
