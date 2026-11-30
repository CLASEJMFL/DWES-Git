# Peticiones para Postman

Base: `http://localhost:8080/ChatGpt/Ejercicio3/api.php`

| Método | URL | Body |
|---|---|---|
| GET | `...?id=1` | ninguno |
| GET | `...?categoria=Informatica` | ninguno |
| GET | `...?proveedor=Logitech` | ninguno |
| GET | URL base | ninguno |
| POST | URL base | JSON con nombre, precio, categoria, proveedor |
| PUT | URL base | JSON anterior más `id` existente |
| DELETE | URL base | x-www-form-urlencoded: `id=1` |

Para POST/PUT selecciona Body → raw → JSON. Comprueba también un ID inexistente para verificar el 404.
