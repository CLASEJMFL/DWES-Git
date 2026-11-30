# Ejercicio 1 resuelto — PDO, CRUD, GET, POST, LIMIT y exportación

## Enunciado
Gestionar alumnos en la tabla `alumnos`: alta, baja, modificación, listado, límite de registros y exportación CSV/JSON.
La conexión se reutiliza desde `src/conexion.php`; no se modifica.

## Cómo hacerlo
1. Abre `index.php` para insertar un alumno mediante POST.
2. En `listar.php?limite=5` consulta como máximo cinco registros (GET + LIMIT).
3. Usa los enlaces de cada fila para editar o eliminar.
4. `exportar_csv.php` genera el CSV y `exportar_json.php` devuelve JSON.
5. Revisa las consultas preparadas y la validación del límite.

## Archivos
- `index.php`: formulario.
- `insertar.php`: INSERT.
- `listar.php`: SELECT con LIMIT y foreach.
- `editar.php`: SELECT por id y UPDATE.
- `eliminar.php`: DELETE por id.
- `exportar_csv.php`, `exportar_json.php`: exportaciones.

## Prueba
Entra en `http://localhost:8080/ChatGpt/Ejercicio1/`.
