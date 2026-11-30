# Ejercicio 3 resuelto — Objetos, JSON y API REST

## Enunciado
Gestionar productos por medio de una clase PHP y un servicio REST. Operaciones: GET (todos, por id, categoría o proveedor), POST (alta), PUT (modificación) y DELETE (baja). Comprobar la existencia del producto y responder con código HTTP y JSON.

## Cómo hacerlo y probarlo
1. `modelo/Producto.php` contiene el objeto, atributos privados, getters/setters y operaciones de acceso a datos.
2. `api.php` lee `$_SERVER['REQUEST_METHOD']` y distribuye las peticiones.
3. GET utiliza `$_GET`; POST lee JSON desde `php://input`; PUT y DELETE también leen el cuerpo con `file_get_contents('php://input')`.
4. La API responde con `http_response_code()` y `json_encode()`.
5. Importa o reproduce las peticiones descritas en `postman.md`.
6. Abre `cliente.php` para probar formularios desde el navegador.

## URL base
`http://localhost:8080/ChatGpt/Ejercicio3/api.php`
