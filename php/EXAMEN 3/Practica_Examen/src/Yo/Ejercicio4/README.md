# Ejercicio 4 — PDO y gestión de clientes (SIN RESOLVER)

## Enunciado
La base de datos `ejercicios` contiene la tabla `clientes` con `id`, `nombre`, `apellidos` y `productos_comprados`. La tabla está creada en `init.sql` y tiene registros de ejemplo.

## Qué tienes que hacer
1. Utiliza la conexión común `src/conexion.php`. No la edites.
2. Crea un formulario de alta de clientes y envía los datos mediante POST.
3. Inserta con PDO usando `prepare()` y `execute()`.
4. Crea un listado con `foreach` y muestra los datos escapando el HTML.
5. Recoge mediante GET un parámetro `limite` y limita el SELECT con `LIMIT` (máximo 10).
6. Implementa edición (GET para cargar el cliente y POST para guardar cambios).
7. Implementa eliminación por ID.
8. Añade una página que muestre únicamente los clientes con más de 10 productos comprados.
9. Redirecciona al listado tras las operaciones que modifican datos.
10. Exporta el listado a CSV y a JSON.

## Orden recomendado
- `index.php`: formulario de alta.
- `insertar.php`: validación e INSERT.
- `listar.php`: GET + LIMIT + foreach.
- `editar.php`: SELECT y UPDATE.
- `eliminar.php`: DELETE.
- `clientes_frecuentes.php`: consulta `productos_comprados > 10` y redirección/listado.
- `exportar_csv.php` y `exportar_json.php`: exportaciones.

## Pistas
- La conexión está en `$CONEXION`.
- Para recoger el límite: `$_GET['limite']` y convertirlo a entero. Valida el rango antes de incorporarlo a la consulta.
- Usa `fetchAll(PDO::FETCH_ASSOC)` para obtener un array asociativo.
- Para el filtro de clientes frecuentes, usa `WHERE productos_comprados > 10`.
- Para exportar JSON: `json_encode()`.
- Para CSV: `fopen()`, `fputcsv()` y `fclose()`.

## Comprobación
Prueba altas, edición, borrado, límites 3 y 10, y el filtro de más de 10 productos.
