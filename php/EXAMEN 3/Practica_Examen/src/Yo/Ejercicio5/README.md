# Ejercicio 5 — Modelo Vista Controlador de videojuegos (SIN RESOLVER)

## Enunciado
Gestionar la tabla `videojuegos` de la base de datos `ejercicios`. Sus campos son `id`, `nombre`, `plataforma`, `genero` y `precio`. La tabla se crea desde `init.sql`.

## Qué tienes que hacer
1. Diseña una estructura MVC con carpetas `modelo`, `vista` y `controlador`.
2. Crea una clase abstracta `Modelo` que utilice la conexión común `src/conexion.php`.
3. Declara en la clase abstracta `insertar()`, `modificar()`, `eliminar($id)` y `obtenerTodos()`.
4. Crea la clase `Videojuego` que herede de `Modelo`.
5. Define atributos privados para id, nombre, plataforma, género y precio.
6. Crea los getters y setters.
7. Implementa los cuatro métodos de acceso a datos con PDO y consultas preparadas.
8. Crea un controlador que interprete las acciones de alta, modificación y borrado.
9. Crea una vista con formulario de alta y tabla HTML para listar videojuegos.
10. Para borrar, envía el ID por GET al controlador.
11. Para insertar y modificar, recoge los datos por POST.
12. Tras cada operación correcta, redirecciona a la página principal.

## Estructura orientativa
```text
Ejercicio5/
  modelo/Modelo.php
  modelo/Videojuego.php
  controlador/VideojuegoController.php
  vista/videojuegos.php
  index.php
  README.md
```

## Pistas
- `Modelo` debe ser `abstract`.
- Los atributos de `Videojuego` deben ser `private`.
- La vista no debe contener consultas SQL.
- El controlador crea/usa el modelo y decide qué operación ejecutar.
- Usa `require_once` con rutas basadas en `__DIR__` para evitar problemas de rutas.
- Valida el ID y los campos antes de ejecutar consultas.

## Comprobación
Inserta dos videojuegos, modifica uno y elimina otro. Comprueba que el listado se actualiza después de cada redirección.
