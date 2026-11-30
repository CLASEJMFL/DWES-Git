# Ejercicio 6 — API REST de libros y cliente PHP (SIN RESOLVER)

## Enunciado
Gestionar libros de la tabla `libros` de la base de datos `ejercicios`. Campos: `id`, `titulo`, `autor`, `categoria` y `precio`. La tabla y dos registros de ejemplo se crean desde `init.sql`.

## Apartado 1. Clase y acceso a datos
1. Crea una clase `Libro` con atributos privados y getters/setters.
2. Implementa métodos para insertar, modificar, eliminar, consultar todos y consultar por ID.
3. Añade métodos para consultar por categoría y por autor.

## Apartado 2. Servicio REST
Crea `api.php` y detecta el método con `$_SERVER['REQUEST_METHOD']`.

- **GET:** consultar todos los libros o un libro por ID. Si el ID no existe, responder 404. Si existe, devolver JSON.
- **DELETE:** leer el ID del cuerpo con `file_get_contents('php://input')` y `parse_str()` (o aceptar ID por query string). Comprobar existencia; borrar y responder 200 con `Libro eliminado correctamente`; si no existe, 404.
- **POST:** leer el JSON con `file_get_contents('php://input')`, convertirlo con `json_decode()`, crear el objeto e insertar. Responder 200 con `Libro insertado correctamente`.
- **PUT:** leer JSON, comprobar que el ID existe, actualizar y responder 200; si no existe, 404.
- Devuelve las respuestas mediante `json_encode()` y establece el estado con `http_response_code()`.

## Apartado 3. Cliente
Crea `cliente.php` con formularios para GET, POST, PUT y DELETE. El cliente debe llamar a `api.php` mediante URL y `file_get_contents()`. Para POST/PUT/DELETE configura un contexto HTTP con `stream_context_create()` y el método adecuado. Muestra la respuesta JSON.

## Apartado 4. Pruebas Postman
Guarda y prueba estas peticiones:
- GET todos los libros.
- GET un libro existente.
- GET un ID inexistente (404).
- POST alta.
- PUT modificación de un libro existente.
- PUT de un ID inexistente (404).
- DELETE de un libro existente.
- DELETE de un ID inexistente (404).

## Pistas
- GET puede recibir el ID en `$_GET`.
- POST y PUT suelen enviar JSON en el cuerpo.
- `json_decode($contenido)` devuelve un objeto por defecto; accede a sus propiedades con `->`.
- `php://input` permite leer el cuerpo de peticiones que no llegan como formulario POST tradicional.
- No uses tokens en este ejercicio.
- No es necesario devolver el texto descriptivo del estado HTTP junto a cada respuesta, salvo que quieras añadirlo como mensaje JSON.

## Comprobación
Verifica que los códigos HTTP y los mensajes coinciden con cada caso y guarda las peticiones en una colección de Postman.
