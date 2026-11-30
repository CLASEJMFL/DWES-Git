# Ejercicio 2 resuelto — Modelo Vista Controlador

## Enunciado
Aplicación para gestionar pizzas (nombre, ingredientes y precio) mediante una arquitectura MVC. El modelo contiene una clase abstracta y la clase concreta implementa CRUD.

## Cómo hacerlo y probarlo
1. La conexión se importa desde `src/conexion.php`.
2. `modelo/Modelo.php` define la clase abstracta y los métodos obligatorios.
3. `modelo/Pizza.php` hereda de Modelo, define atributos privados, getters/setters y operaciones PDO.
4. `controlador/PizzaController.php` interpreta las acciones y redirige tras las operaciones.
5. `vista/pizzas.php` muestra el formulario y el listado; no ejecuta SQL.
6. Abre `http://localhost:8080/ChatGpt/Ejercicio2/`.

## Archivos
`index.php` punto de entrada; `modelo/` lógica y datos; `controlador/` acciones; `vista/` presentación.
