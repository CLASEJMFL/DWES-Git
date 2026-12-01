# Prácticas de PHP — solución de los tres bloques

Proyecto preparado a partir de los tres bloques que has descrito y de los ejercicios de las unidades 10, 11 y 12 del PDF. Se conserva Docker y la conexión PDO, pero se ordena el trabajo en tres ejercicios independientes. El bloque REST incluye además la parte de alumnos/matrículas equivalente al ejercicio 4 de la unidad 12.

## Arranque

1. Descomprime el ZIP.
2. Abre una terminal en la carpeta del proyecto.
3. Ejecuta `docker compose up --build -d`.
4. Abre [http://localhost:8080](http://localhost:8080).
5. Para detenerlo: `docker compose down`.

MySQL se inicializa desde `init.sql`. Si ya habías arrancado el contenedor y cambias el SQL, el volumen de datos existente no se reinicia automáticamente. Para recrear la base de datos de prácticas desde cero (se perderán los cambios hechos en las tablas), ejecuta `docker compose down -v` y después `docker compose up --build -d`.

Dentro de Docker, PHP se conecta al host `db`; desde el navegador se entra por `localhost:8080`. Usuario y contraseña de MySQL del entorno didáctico: `root` / `root`.

---

# Ejercicio 1 — Acceso a base de datos, CRUD, LIMIT, CSV y JSON

**Archivos:** `src/Ejercicio1/`

## Qué incluye

- Una base de datos `acceso` con una sola tabla: `alumno`.
- Diez registros iniciales de ejemplo, no más.
- Conexión PDO creada mediante `conectar('acceso')`, con excepciones activadas.
- Listado con `LIMIT 10` y `OFFSET`. La página se elige con `GET` (`?pagina=1`, `?pagina=2`).
- Alta, actualización y borrado con formularios `POST`.
- Importación de un CSV a la tabla.
- Lectura del CSV y presentación de sus datos en un formulario.
- Exportación del resultado de la base de datos a JSON.

## Recorrido del código

1. `config.php`: función `conectar()` crea el objeto PDO. El `try/catch` captura `PDOException`; el modo `PDO::ERRMODE_EXCEPTION` hace que los fallos SQL también generen excepciones.
2. `index.php`: ejecuta `SELECT ... LIMIT :limite OFFSET :offset`. Los valores de LIMIT/OFFSET se enlazan como enteros para que la paginación sea segura. El `GET` solo elige la página.
3. `accion.php`: recibe `$_POST['accion']`. Según el valor ejecuta `INSERT`, `UPDATE` o `DELETE` con consultas preparadas. Después usa `header('Location: index.php')` para redirigir y evitar reenviar el formulario al actualizar el navegador.
4. `editar.php`: recibe el identificador por `GET`, busca el registro y muestra un formulario. Al guardar, el formulario manda los cambios por `POST`.
5. `importar.php`: recibe el archivo, lo lee con `fgetcsv()` y guarda cada fila con un `INSERT` preparado. La transacción permite confirmar todo el lote o deshacerlo si hay un error.
6. `csv_formulario.php`: abre `alumnos.csv`, transforma cada línea en un array asociativo y rellena campos HTML.
7. `exportar_json.php`: recupera filas y `json_encode()` convierte el array PHP en JSON.

## Probar

- Alta: introduce nombre y calificación en la página principal.
- Modificación: pulsa Editar y guarda los cambios.
- Baja: pulsa Borrar y confirma.
- Paginación: el enlace Siguiente página pasa `pagina` por GET. Con los diez registros iniciales solo hay una página; si importas más filas o creas altas, aparecerá la siguiente.
- CSV: el archivo de ejemplo está en `src/Ejercicio1/alumnos.csv`. Se puede cargar desde el formulario de importación.
- JSON: abre `Ejercicio1/exportar_json.php`.

**Nota sobre las diez filas:** la tabla arranca con diez registros de muestra. El ejercicio permite añadir más; por eso LIMIT limita cada página a diez, pero no se impone un máximo permanente de diez filas.

---

# Ejercicio 2 — Modelo Vista Controlador (MVC)

**Archivos:** `src/Ejercicio2/`

Se utiliza una pizzería como ejemplo práctico, con la tabla `pizza` y los campos `id`, `nombre`, `ingredientes` y `precio`.

## Estructura MVC

- `Model/Modelo.php`: clase abstracta. Guarda la conexión PDO y declara los métodos abstractos `insert()`, `update()` y `delete()`.
- `Model/Pizza.php`: modelo concreto con atributos privados, constructor, getters y setters. Implementa `insert`, `update`, `delete`, `getAll` y `getById`.
- `Controller/PizzaController.php`: recibe las acciones de la aplicación, crea/recupera objetos del modelo y decide qué vista mostrar o a dónde redirigir.
- `View/lista.php`: muestra las pizzas y el formulario de alta.
- `View/formulario.php`: formulario reutilizado para alta y modificación.
- `accion.php`: punto de entrada para las acciones `guardar`, `editar` y `borrar`.
- `index.php`: arranca el controlador y muestra el listado.

## Cómo funciona

1. El usuario abre `Ejercicio2/index.php`.
2. El controlador solicita al modelo `Pizza::getAll()`.
3. El modelo consulta la tabla y convierte cada fila en un objeto `Pizza`.
4. La vista recorre el array de objetos y usa los getters para mostrar sus propiedades.
5. El formulario envía los campos por POST. El controlador crea el objeto y llama a `insert()` si no tiene id o a `update()` si lo tiene.
6. El borrado se envía por POST; el controlador recupera la pizza y llama a `delete()`.
7. Tras una operación correcta, el controlador redirige al listado.

La clase abstracta sirve como contrato: obliga a que los modelos concretos implementen las operaciones CRUD. Los atributos del modelo son privados y se accede a ellos mediante getters y setters.

---

# Ejercicio 3 — Objetos, CSV, JSON y servicios REST de productos

**Archivos principales:** `src/Ejercicio3/api.php`, `convertir.php`, `cliente.php`.

La tabla `producto` contiene `id`, `nombre`, `precio`, `imagen_url`, `categoria` y `proveedor`. No se utiliza TOKEN en este bloque, tal como indican las notas del ejercicio.

## API de productos

La URL base es `http://localhost:8080/Ejercicio3/api.php`.

| Método | Ejemplo | Función |
|---|---|---|
| GET | `api.php` | Devuelve todos los productos en JSON |
| GET | `api.php?id=1` | Busca un producto concreto |
| GET | `api.php?categoria=Informatica` | Filtra por categoría |
| GET | `api.php?proveedor=Logitech` | Filtra por proveedor |
| POST | cuerpo JSON con datos | Da de alta un producto |
| PUT | cuerpo JSON con `id` y campos | Actualiza un producto existente |
| DELETE | cuerpo JSON con `id` | Borra el producto |

Cada respuesta incluye el código HTTP, el mensaje y los datos. Si GET no encuentra productos devuelve 404. DELETE devuelve 200 y el mensaje `Se ha borrado correctamente.` cuando borra un registro. PUT devuelve 200 si actualiza y 404 si el producto no existe. POST devuelve 200 tras el alta.

### Ejemplos de cuerpos JSON

POST:
```json
{
  "nombre": "Webcam",
  "precio": 35.9,
  "imagen_url": "https://example.com/webcam.jpg",
  "categoria": "Informatica",
  "proveedor": "Logitech"
}
```

PUT:
```json
{
  "id": 1,
  "nombre": "Teclado mecánico",
  "precio": 39.9
}
```

DELETE:
```json
{
  "id": 1
}
```

GET y POST leen los parámetros de consulta/formulario (`$_GET`, `$_POST` y `$_REQUEST` como mecanismo PHP de parámetros). PUT y DELETE leen el cuerpo bruto con `file_get_contents('php://input')` y lo convierten a array con `json_decode()`.

## CSV y JSON

`convertir.php` obtiene filas como objetos PHP, escribe sus propiedades en un CSV con `fputcsv()`, vuelve a leer ese CSV y construye un array que finalmente se codifica con `json_encode()`. Para descargar el CSV usa `convertir.php?formato=csv`.

## Acceso a una URL externa

`api.php?externa=https%3A%2F%2Fiespoligonosur.com` intenta acceder a la web mediante `file_get_contents()` y un tiempo máximo de espera. Si no puede acceder devuelve un error HTTP 502; una URL no válida devuelve 400. La disponibilidad depende de que el servidor tenga salida a Internet y de que el sitio responda.

## Cliente web

`cliente.php` presenta formularios para GET, POST, PUT y DELETE. `cliente_accion.php` toma los campos del formulario, los convierte a JSON y realiza la petición con el método HTTP correspondiente. Esto permite practicar el patrón cliente-servidor sin depender solo de Postman.

---

# Parte adicional — Servicio REST de alumnos y matrículas (ejercicio 4 de la unidad 12)

**Archivos:** `src/Ejercicio3/alumnos_api.php` y `alumnos_cliente.php`.

Este apartado sigue el ejercicio 4 del PDF: consulta de alumnos por grupo/curso, búsqueda por nombre, asignaturas de un alumno, matriculación, cambio de grupo y borrado de alumno. No utiliza TOKEN.

## Endpoints

| Método | URL / cuerpo | Acción |
|---|---|---|
| GET | `alumnos_api.php?curso=2DAW` | Alumnos de un grupo |
| GET | `alumnos_api.php?nombre=Al` | Alumnos cuyo nombre contiene la cadena |
| GET | `alumnos_api.php?matricula=A001` | Asignaturas en las que está matriculado el alumno |
| POST | `{"matricula":"A001","codigo_asignatura":2}` | Matricular alumno en asignatura |
| PUT | `{"matricula":"A001","curso":"2DAW"}` | Cambiar el curso/grupo |
| DELETE | `{"matricula":"A001"}` | Borrar alumno |

El servidor verifica que el alumno exista antes de matricularlo o cambiarle el grupo. También comprueba que exista la asignatura antes de crear la matrícula. Al borrar un alumno, la clave foránea elimina sus matrículas relacionadas (`ON DELETE CASCADE`).

## Probar en Postman

1. Crear una colección llamada `Práctica PHP`.
2. Añadir las tres peticiones GET indicadas arriba, método GET y sin cuerpo.
3. Para POST, seleccionar `Body > raw > JSON`, pegar el JSON de matriculación y enviar.
4. Para PUT, seleccionar `Body > raw > JSON`, enviar matrícula y nuevo curso.
5. Para DELETE, seleccionar `Body > raw > JSON`, enviar la matrícula.
6. Guardar cada petición en la colección con nombres como `GET alumnos por curso`, `POST matricular`, `PUT cambiar grupo` y `DELETE alumno`.
7. Probar también un alumno inexistente para comprobar la respuesta 404 y una matrícula duplicada para comprobar el 409.

Los formularios de `alumnos_cliente.php` son la segunda parte solicitada en el enunciado: una página que actúa como cliente y realiza las peticiones al servidor.

---

## Códigos HTTP usados

- `200`: operación o consulta correcta.
- `400`: datos o parámetros no válidos.
- `404`: recurso solicitado inexistente.
- `405`: método HTTP no admitido.
- `409`: conflicto, por ejemplo una matrícula duplicada.
- `500`: error interno de servidor.
- `502`: el servidor no ha podido acceder al sitio externo.

## Observaciones

- Las consultas SQL usan sentencias preparadas para evitar inyección SQL.
- No hay autenticación ni TOKEN en la API de productos ni en la de alumnos, según las indicaciones del ejercicio.
- Las contraseñas de Docker son solo para prácticas locales; no deben usarse así en producción.
