# EJERCICIO 3 — OBJETOS, CSV, JSON Y SERVICIOS WEB

## 1. Objetivo del ejercicio

El objetivo es trabajar con información de productos y aprender a utilizar servicios web mediante peticiones HTTP.

En este ejercicio practicamos:

- Trabajar con objetos y datos de una base de datos.
- Convertir objetos a CSV.
- Leer información CSV y convertirla a JSON.
- Acceder a una URL externa.
- Obtener información mediante GET.
- Dar de alta productos mediante POST.
- Modificar productos mediante PUT.
- Eliminar productos mediante DELETE.
- Recoger información de formularios.
- Convertir información de formularios a JSON.
- Leer el cuerpo de una petición HTTP.
- Decodificar JSON con `json_decode()`.
- Comprobar si existe un producto antes de modificarlo o borrarlo.
- Devolver códigos de estado HTTP y mensajes.
- Crear una página que actúe como cliente del servicio web.
- Probar las peticiones mediante Postman.

En la API de productos de este ejercicio no se utiliza TOKEN.

---

## 2. ¿Qué es un servicio web?

Un servicio web permite que una aplicación se comunique con otra mediante peticiones HTTP.

En nuestro caso tenemos dos partes:

1. **Servidor:** contiene la API y realiza las operaciones sobre la base de datos.
2. **Cliente:** envía peticiones al servidor para consultar, insertar, modificar o eliminar productos.

Por ejemplo:

- El cliente solicita todos los productos.
- El servidor consulta MySQL.
- El servidor convierte los resultados a JSON.
- El cliente recibe la respuesta.

### Esquema general

```text
              CLIENTE
                 |
                 |
           PETICIÓN HTTP
                 |
                 v
              SERVIDOR
                 |
                 v
             API REST
                 |
                 v
           BASE DE DATOS
                 |
                 v
           RESULTADO SQL
                 |
                 v
          RESPUESTA JSON
                 |
                 v
              CLIENTE
```

---

## 3. Estructura de archivos

El ejercicio está organizado de esta manera:

```text
Ejercicio3/
│
├── api.php
├── convertir.php
├── cliente.php
├── cliente_accion.php
│
├── alumnos_api.php
├── alumnos_cliente.php
├── alumnos_cliente_accion.php
│
└── README.md
```

| Archivo | Función |
|---|---|
| `api.php` | API REST que gestiona los productos. |
| `convertir.php` | Convierte objetos a CSV y CSV a JSON. |
| `cliente.php` | Formularios para enviar peticiones a la API de productos. |
| `cliente_accion.php` | Envía las peticiones POST, PUT y DELETE. |
| `alumnos_api.php` | Servicio web adicional para alumnos y matrículas. |
| `alumnos_cliente.php` | Formularios del cliente para alumnos. |
| `alumnos_cliente_accion.php` | Envía las peticiones del cliente de alumnos. |

---

## 4. Base de datos de productos

La base de datos se llama `servicios`.

La tabla principal del ejercicio es `producto`.

```sql
CREATE TABLE IF NOT EXISTS producto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    precio DECIMAL(8,2) NOT NULL,
    imagen_url VARCHAR(255) NOT NULL DEFAULT '',
    categoria VARCHAR(80) NOT NULL,
    proveedor VARCHAR(100) NOT NULL
);
```

Explicación de los campos:

- `id`: identificador del producto.
- `nombre`: nombre del producto.
- `precio`: precio.
- `imagen_url`: dirección de la imagen del producto.
- `categoria`: categoría a la que pertenece.
- `proveedor`: proveedor del producto.

Se insertan tres productos de ejemplo:

```sql
INSERT INTO producto
(nombre,precio,imagen_url,categoria,proveedor)
VALUES
('Teclado',25.00,'https://example.com/teclado.jpg','Informatica','Logitech'),
('Ratón',15.00,'https://example.com/raton.jpg','Informatica','Logitech'),
('Monitor',180.00,'https://example.com/monitor.jpg','Informatica','Samsung');
```

Estos registros permiten probar las consultas GET, los filtros por categoría y proveedor y las demás operaciones.

---

## 5. API REST: api.php

Este archivo es el servidor de la API.

Su función es recibir las peticiones HTTP y ejecutar la operación correspondiente.

La URL base es:

```text
http://localhost:8080/Ejercicio3/api.php
```

Los métodos HTTP utilizados son:

| Método | Función |
|---|---|
| GET | Consultar productos. |
| POST | Dar de alta un producto. |
| PUT | Modificar un producto. |
| DELETE | Eliminar un producto. |

Cada método realiza una operación diferente.

### 5.1. Indicar que la respuesta será JSON

```php
header('Content-Type: application/json; charset=utf-8');
```

Esta cabecera indica que la respuesta del servidor se devuelve en formato JSON.

JSON es un formato de intercambio de información que utiliza estructuras de claves y valores.

### 5.2. Función respuesta()

```php
function respuesta(
    int $estado,
    string $mensaje,
    mixed $datos = null
): never {
    http_response_code($estado);

    echo json_encode([
        'codigo' => $estado,
        'mensaje' => $mensaje,
        'datos' => $datos
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

    exit;
}
```

Esta función centraliza las respuestas de la API.

Recibe tres parámetros:

- `$estado`: código HTTP.
- `$mensaje`: texto que explica el resultado.
- `$datos`: información que queremos devolver.

Después:

1. `http_response_code()` establece el código HTTP.
2. `json_encode()` convierte el array PHP a JSON.
3. `echo` envía el JSON al cliente.
4. `exit` detiene la ejecución.

`mixed` significa que el parámetro puede recibir diferentes tipos de datos.

`never` indica que la función no devuelve el control al código que la ha llamado porque termina la ejecución.

Ejemplo de respuesta:

```json
{
    "codigo": 200,
    "mensaje": "Productos obtenidos correctamente.",
    "datos": [
        {
            "id": 1,
            "nombre": "Teclado",
            "precio": "25.00"
        }
    ]
}
```

---

## 6. Identificar el método HTTP

```php
$metodo = $_SERVER['REQUEST_METHOD'];
```

`$_SERVER` es una variable superglobal de PHP.

`REQUEST_METHOD` indica qué método HTTP ha utilizado el cliente.

Puede devolver:

- `GET`
- `POST`
- `PUT`
- `DELETE`

Después utilizamos condiciones:

```php
if ($metodo === 'GET') {
    // Consultar.
}

if ($metodo === 'POST') {
    // Insertar.
}

if ($metodo === 'PUT') {
    // Actualizar.
}

if ($metodo === 'DELETE') {
    // Borrar.
}
```

Así la API sabe qué operación tiene que realizar.

---

## 7. Petición GET: consultar productos

GET se utiliza para recuperar información del servidor.

La API permite consultar todos los productos o aplicar filtros.

### 7.1. Consultar todos los productos

URL:

```text
http://localhost:8080/Ejercicio3/api.php
```

Consulta SQL:

```sql
SELECT * FROM producto ORDER BY id;
```

En PHP:

```php
$q = $db->query(
    'SELECT * FROM producto ORDER BY id'
);

$productos = $q->fetchAll();
```

- `SELECT`: consulta datos.
- `query()`: ejecuta una consulta SQL.
- `fetchAll()`: obtiene todos los registros.
- `ORDER BY id`: ordena los productos por identificador.

Después comprobamos si existen productos:

```php
if (!$productos) {
    respuesta(404, 'No se han encontrado productos.');
}
```

Si existen, devolvemos:

```php
respuesta(
    200,
    'Productos obtenidos correctamente.',
    $productos
);
```

### 7.2. Consultar un producto por identificador

URL:

```text
api.php?id=1
```

En PHP:

```php
$q = $db->prepare(
    'SELECT * FROM producto WHERE id=?'
);

$q->execute([(int)$_GET['id']]);

$productos = $q->fetchAll();
```

Utilizamos:

- `$_GET`: recoge el identificador de la URL.
- `(int)`: convierte el identificador a entero.
- `prepare()`: prepara la consulta.
- `execute()`: ejecuta la consulta.

Si no encuentra el producto:

```php
respuesta(404, 'Producto no encontrado.');
```

Si lo encuentra, devuelve 200 con sus datos.

### 7.3. Consultar por categoría

URL:

```text
api.php?categoria=Informatica
```

Consulta SQL:

```sql
SELECT *
FROM producto
WHERE categoria LIKE ?
ORDER BY id;
```

En PHP:

```php
$q = $db->prepare(
    'SELECT * FROM producto
     WHERE categoria LIKE ?
     ORDER BY id'
);

$q->execute([
    '%' . $_GET['categoria'] . '%'
]);
```

`LIKE` permite realizar búsquedas de texto.

El símbolo `%` representa cualquier secuencia de caracteres.

Por ejemplo:

```sql
WHERE categoria LIKE '%Informatica%'
```

Busca categorías que contengan la palabra Informatica.

### 7.4. Consultar por proveedor

URL:

```text
api.php?proveedor=Logitech
```

Consulta:

```sql
SELECT *
FROM producto
WHERE proveedor LIKE ?
ORDER BY id;
```

La lógica es la misma que en la búsqueda por categoría, pero se aplica al campo `proveedor`.

### 7.5. ¿Qué diferencia hay entre fetch() y fetchAll()?

- `fetch()`: recupera un registro.
- `fetchAll()`: recupera todos los registros del resultado.

En esta API se utiliza `fetchAll()` para las consultas de productos.

---

## 8. Petición POST: dar de alta un producto

POST se utiliza para crear un registro nuevo.

El cliente envía los datos del producto al servidor.

Ejemplo de JSON:

```json
{
    "nombre": "Webcam",
    "precio": 35.9,
    "imagen_url": "https://example.com/webcam.jpg",
    "categoria": "Informatica",
    "proveedor": "Logitech"
}
```

### 8.1. Recoger los datos

En el código:

```php
$entrada = $_REQUEST;
```

`$_REQUEST` permite recoger parámetros procedentes de GET, POST y cookies, según la configuración de PHP.

Después, si no hay datos en el formulario, el código intenta leer un JSON:

```php
if (!$entrada) {
    $json = json_decode(
        file_get_contents('php://input'),
        true
    );

    $entrada = is_array($json) ? $json : [];
}
```

Explicación:

- `file_get_contents('php://input')`: lee el cuerpo bruto de la petición HTTP.
- `json_decode()`: transforma el JSON en datos PHP.
- El segundo parámetro `true` hace que el resultado sea un array asociativo.
- `is_array()`: comprueba que el resultado sea un array.

**Importante:** en una petición POST de formulario podemos utilizar `$_POST` o `$_REQUEST`. Si el cliente envía JSON directamente, lo normal es leer `php://input` y utilizar `json_decode()`.

### 8.2. Comprobar los campos obligatorios

```php
foreach (
    ['nombre','precio','categoria','proveedor']
    as $campo
) {
    if (
        !isset($entrada[$campo]) ||
        trim((string)$entrada[$campo]) === ''
    ) {
        respuesta(400, "Falta el campo {$campo}.");
    }
}
```

`foreach` recorre los campos obligatorios.

`isset()` comprueba si existe una variable o índice.

`trim()` elimina espacios al principio y al final.

Si falta algún dato, la API devuelve un error 400.

### 8.3. Insertar el producto

```php
$q = $db->prepare(
    'INSERT INTO producto
     (nombre,precio,imagen_url,categoria,proveedor)
     VALUES(?,?,?,?,?)'
);

$q->execute([
    $entrada['nombre'],
    (float)$entrada['precio'],
    $entrada['imagen_url'] ?? '',
    $entrada['categoria'],
    $entrada['proveedor']
]);
```

Utilizamos `INSERT INTO` para crear el producto.

Después devolvemos:

```php
respuesta(
    200,
    'Se ha dado de alta el producto.',
    ['id' => (int)$db->lastInsertId()]
);
```

`lastInsertId()` devuelve el último identificador generado automáticamente.

---

## 9. Petición PUT: modificar un producto

PUT se utiliza para modificar un registro existente.

Ejemplo de JSON:

```json
{
    "id": 1,
    "nombre": "Teclado mecánico",
    "precio": 39.9
}
```

### 9.1. Leer el cuerpo de la petición

```php
$entrada = json_decode(
    file_get_contents('php://input'),
    true
) ?? [];
```

¿Por qué no utilizamos directamente `$_POST`?

Porque PHP no rellena automáticamente `$_POST` cuando recibimos una petición PUT.

Por eso necesitamos:

- `file_get_contents('php://input')`: lee el cuerpo de la petición.
- `json_decode()`: convierte el JSON en un array PHP.
- `?? []`: utiliza un array vacío si no se ha recibido información válida.

### 9.2. Obtener el identificador

```php
$id = (int)(
    $entrada['id'] ??
    $_GET['id'] ??
    0
);
```

Buscamos el identificador primero en el JSON y después en la URL.

Si no existe un identificador válido:

```php
if ($id <= 0) {
    respuesta(400, 'Indica un id válido.');
}
```

### 9.3. Comprobar si existe el producto

```php
$q = $db->prepare(
    'SELECT id FROM producto WHERE id=?'
);

$q->execute([$id]);

if (!$q->fetch()) {
    respuesta(
        404,
        'No se puede actualizar: producto no encontrado.'
    );
}
```

Este paso es fundamental.

Antes de modificar un producto comprobamos que realmente existe.

Si no existe, devolvemos un código 404.

### 9.4. Actualizar los datos

El código recupera los datos actuales:

```php
$actual = $db->prepare(
    'SELECT * FROM producto WHERE id=?'
);

$actual->execute([$id]);

$anterior = $actual->fetch();
```

Después utiliza los valores nuevos recibidos y conserva los anteriores cuando un campo no se ha enviado.

Finalmente ejecuta:

```sql
UPDATE producto
SET nombre=?, precio=?, imagen_url=?,
    categoria=?, proveedor=?
WHERE id=?;
```

Así podemos modificar solo algunos campos sin perder el resto de la información.

Si todo va bien:

```php
respuesta(
    200,
    'Producto actualizado correctamente.',
    ['id' => $id]
);
```

---

## 10. Petición DELETE: eliminar un producto

DELETE se utiliza para borrar un registro.

Ejemplo del JSON:

```json
{
    "id": 1
}
```

### 10.1. Leer el cuerpo

```php
$entrada = json_decode(
    file_get_contents('php://input'),
    true
) ?? [];
```

Al igual que con PUT, leemos el contenido de la petición mediante `php://input`.

### 10.2. Obtener el identificador

```php
$id = (int)(
    $entrada['id'] ??
    $_GET['id'] ??
    0
);
```

El identificador puede recibirse en el JSON o en la URL.

### 10.3. Ejecutar DELETE

```php
$q = $db->prepare(
    'DELETE FROM producto WHERE id=?'
);

$q->execute([$id]);
```

`DELETE FROM` elimina el producto que coincide con ese identificador.

Después comprobamos si se ha borrado algún registro:

```php
if (!$q->rowCount()) {
    respuesta(
        404,
        'Producto no encontrado; no se ha borrado.'
    );
}
```

`rowCount()` devuelve el número de filas afectadas por la última operación.

Si no se ha borrado ningún producto, devolvemos 404.

Si se ha borrado:

```php
respuesta(
    200,
    'Se ha borrado correctamente.',
    ['id' => $id]
);
```

---

## 11. Códigos de estado HTTP

Los códigos HTTP indican el resultado de una petición.

En este ejercicio se utilizan:

| Código | Significado | Cuándo aparece |
|---|---|---|
| 200 | Correcto | Consulta, alta, actualización o borrado realizado correctamente. |
| 400 | Solicitud incorrecta | Faltan datos o los parámetros no son válidos. |
| 404 | No encontrado | El producto no existe o no hay resultados. |
| 405 | Método no permitido | Se utiliza un método HTTP que no está admitido. |
| 500 | Error interno | Se produce un error inesperado en el servidor. |
| 502 | Error de comunicación | No se puede acceder al servicio externo. |

Una respuesta puede contener:

- Código HTTP.
- Mensaje.
- Datos.

Por ejemplo:

```json
{
    "codigo": 404,
    "mensaje": "Producto no encontrado.",
    "datos": null
}
```

---

## 12. Convertir objetos a CSV y CSV a JSON: convertir.php

Este archivo practica la conversión de información entre diferentes formatos.

El recorrido es:

```text
BASE DE DATOS
      |
      v
OBJETOS PHP
      |
      v
ARCHIVO CSV
      |
      v
LEER CSV
      |
      v
ARRAY PHP
      |
      v
JSON
```

### 12.1. Recuperar los productos como objetos

```php
$filas = $db->query(
    'SELECT id,nombre,precio,categoria,proveedor
     FROM producto ORDER BY id'
)->fetchAll(PDO::FETCH_CLASS);
```

`PDO::FETCH_CLASS` indica a PDO que devuelva los resultados como objetos.

En este caso se crean objetos de la clase estándar `stdClass`, con propiedades correspondientes a las columnas.

Por ejemplo:

```php
$producto->id;
$producto->nombre;
$producto->precio;
```

**Importante:** en esta implementación no se define una clase propia `Producto`. Los registros se recuperan como objetos estándar de PHP.

### 12.2. Crear un archivo CSV

```php
$csv = fopen('php://temp', 'r+');
```

`php://temp` crea un archivo temporal en memoria para trabajar con los datos.

`fopen()` abre ese archivo.

`fputcsv()` permite escribir una fila CSV:

```php
fputcsv(
    $csv,
    ['id','nombre','precio','categoria','proveedor']
);
```

Primero escribimos los nombres de las columnas.

Después recorremos los objetos:

```php
foreach ($filas as $producto) {
    fputcsv($csv, [
        $producto->id,
        $producto->nombre,
        $producto->precio,
        $producto->categoria,
        $producto->proveedor
    ]);
}
```

Cada objeto se convierte en una fila CSV.

### 12.3. Leer el CSV generado

```php
rewind($csv);

$contenido = stream_get_contents($csv);

fclose($csv);
```

- `rewind()`: vuelve al principio del archivo.
- `stream_get_contents()`: lee todo el contenido.
- `fclose()`: cierra el archivo.

### 12.4. Convertir CSV a array PHP

```php
$lineas = array_map(
    'str_getcsv',
    preg_split(
        '/\r\n|\n|\r/',
        $contenido,
        -1,
        PREG_SPLIT_NO_EMPTY
    )
);
```

Explicación:

- `preg_split()`: separa el contenido en líneas.
- `str_getcsv()`: convierte cada línea CSV en un array.
- `array_map()`: aplica `str_getcsv()` a cada línea.

Después separamos los encabezados:

```php
$cabecera = array_shift($lineas);
```

`array_shift()` elimina y devuelve el primer elemento del array.

En este caso devuelve los nombres de las columnas.

Después asociamos cada fila con sus encabezados:

```php
foreach ($lineas as $linea) {
    $datos[] = array_combine($cabecera, $linea);
}
```

`array_combine()` crea un array asociativo utilizando un array como claves y otro como valores.

Ejemplo:

```php
$cabecera = [
    'id',
    'nombre',
    'precio'
];

$linea = [
    '1',
    'Teclado',
    '25.00'
];
```

Resultado:

```php
[
    'id' => '1',
    'nombre' => 'Teclado',
    'precio' => '25.00'
]
```

### 12.5. Convertir el array a JSON

```php
header('Content-Type: application/json; charset=utf-8');

echo json_encode(
    $datos,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);
```

`json_encode()` convierte el array PHP en JSON.

El resultado puede ser:

```json
[
    {
        "id": "1",
        "nombre": "Teclado",
        "precio": "25.00",
        "categoria": "Informatica",
        "proveedor": "Logitech"
    }
]
```

### 12.6. Descargar el CSV

También podemos solicitar directamente el formato CSV:

```text
convertir.php?formato=csv
```

El código comprueba el parámetro GET:

```php
if (($_GET['formato'] ?? 'json') === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');

    header(
        'Content-Disposition: attachment; filename=productos.csv'
    );

    echo $contenido;
    exit;
}
```

- `$_GET['formato']`: recoge el formato solicitado.
- `Content-Type`: indica que se devuelve CSV.
- `Content-Disposition`: indica al navegador que debe descargar un archivo.
- `echo`: envía el contenido.
- `exit`: detiene la ejecución.

Si no indicamos `formato=csv`, el archivo devuelve JSON.

---

## 13. Acceder a una URL externa

En el ejercicio también se practica acceder a una página externa.

La URL utilizada es:

```text
https://iespoligonosur.com
```

La petición se realiza mediante `file_get_contents()`.

Ejemplo de uso:

```php
$contenido = @file_get_contents($url);
```

`file_get_contents()` permite leer el contenido de un archivo o recurso.

Cuando recibe una URL, intenta acceder a ese recurso y recuperar su contenido.

El símbolo `@` suprime la advertencia de PHP si la operación falla. Por eso el código debe comprobar después si el resultado es `false`.

### Comprobar la URL

```php
$url = filter_var(
    $_GET['externa'],
    FILTER_VALIDATE_URL
);
```

`filter_var()` permite validar datos.

`FILTER_VALIDATE_URL` comprueba si la cadena tiene un formato de URL válido.

En el ejercicio también se comprueba que:

- El protocolo sea HTTPS.
- El dominio sea exactamente `iespoligonosur.com`.

Esto evita que se utilice cualquier otra dirección.

### Comprobar si se ha podido acceder

```php
if ($contenido === false) {
    respuesta(
        502,
        'No se pudo acceder a iespoligonosur.com.'
    );
}
```

Si la conexión falla, devolvemos un error 502.

Si funciona:

```php
respuesta(
    200,
    'Acceso correcto.',
    $contenido
);
```

La disponibilidad depende de que el servidor tenga acceso a Internet y de que la página responda.

---

## 14. Cliente web: cliente.php

Este archivo actúa como cliente de la API.

Permite realizar peticiones mediante formularios HTML.

Incluye formularios para:

- GET: consultar productos.
- POST: insertar productos.
- PUT: modificar productos.
- DELETE: eliminar productos.

### 14.1. Formulario GET

```html
<form method="get" action="api.php">
    <input name="id">
    <input name="categoria">
    <input name="proveedor">

    <button>Enviar GET</button>
</form>
```

Los datos se envían en la URL.

Por ejemplo:

```text
api.php?categoria=Informatica
```

El servidor los recibe mediante `$_GET` o `$_REQUEST`.

### 14.2. Formulario POST

```html
<form method="post" action="cliente_accion.php">
    <input type="hidden" name="metodo" value="POST">

    <input name="nombre" required>
    <input name="precio" type="number" required>
    <input name="categoria" required>
    <input name="proveedor" required>

    <button>Dar de alta</button>
</form>
```

El formulario envía los datos al archivo `cliente_accion.php`.

El campo oculto `metodo` indica qué petición debe realizar el cliente.

### 14.3. Formulario PUT

El formulario PUT también utiliza POST para enviar los datos al archivo PHP que actúa como cliente.

El método HTTP real se establece después mediante `stream_context_create()`.

### 14.4. Formulario DELETE

Funciona de la misma manera: el formulario recoge el identificador y el cliente lo envía al servidor utilizando DELETE.

---

## 15. Enviar peticiones HTTP desde PHP: cliente_accion.php

Este archivo recibe los datos de los formularios y realiza una petición HTTP a la API.

### 15.1. Obtener el método

```php
$metodo = $_POST['metodo'] ?? 'POST';

unset($_POST['metodo']);
```

Primero recuperamos el método HTTP que queremos utilizar.

Después eliminamos el campo `metodo` del array porque no es un dato del producto.

### 15.2. Preparar la petición

```php
$url = 'http://127.0.0.1/Ejercicio3/api.php';

$context = stream_context_create([
    'http' => [
        'method' => $metodo,
        'header' => "Content-Type: application/json\r\n",
        'content' => json_encode($_POST),
        'ignore_errors' => true
    ]
]);
```

`stream_context_create()` crea un contexto con las opciones de la petición HTTP.

Sus propiedades principales son:

- `method`: establece el método HTTP.
- `header`: indica que se envía JSON.
- `content`: contiene los datos convertidos a JSON.
- `ignore_errors`: permite leer también las respuestas HTTP de error.

La URL utiliza `127.0.0.1` porque el cliente PHP y Apache están dentro del mismo contenedor web.

### 15.3. Enviar la petición

```php
$respuesta = @file_get_contents(
    $url,
    false,
    $context
);
```

`file_get_contents()` realiza la petición HTTP usando el contexto creado.

Si no puede contactar con la API:

```php
if ($respuesta === false) {
    http_response_code(502);

    exit('No se pudo contactar con la API.');
}
```

Si recibe respuesta, muestra el contenido al usuario.

---

## 16. Parte adicional: API de alumnos y matrículas

El proyecto también incluye un servicio web de alumnos y matrículas.

Se encuentra en:

- `alumnos_api.php`
- `alumnos_cliente.php`
- `alumnos_cliente_accion.php`

Esta parte utiliza la misma idea de servicios web, pero trabaja con alumnos y asignaturas.

### 16.1. Tablas utilizadas

La base de datos contiene tres tablas:

**alumno**

```sql
CREATE TABLE alumno (
    matricula VARCHAR(20) PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    apellidos VARCHAR(120) NOT NULL,
    curso VARCHAR(40) NOT NULL
);
```

**asignatura**

```sql
CREATE TABLE asignatura (
    codigo INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);
```

**alumno_asignatura**

```sql
CREATE TABLE alumno_asignatura (
    matricula VARCHAR(20) NOT NULL,
    codigo_asignatura INT NOT NULL,
    PRIMARY KEY (matricula, codigo_asignatura),
    FOREIGN KEY (matricula)
        REFERENCES alumno(matricula)
        ON DELETE CASCADE,
    FOREIGN KEY (codigo_asignatura)
        REFERENCES asignatura(codigo)
        ON DELETE CASCADE
);
```

La tabla `alumno_asignatura` relaciona alumnos con asignaturas.

Un alumno puede estar matriculado en varias asignaturas y una asignatura puede tener varios alumnos.

La clave primaria compuesta evita repetir la misma matrícula para la misma asignatura.

### 16.2. GET: consultar alumnos

La API permite varias consultas.

**Alumnos de un curso:**

```text
alumnos_api.php?curso=2DAW
```

Consulta:

```sql
SELECT *
FROM alumno
WHERE curso=?
ORDER BY apellidos,nombre;
```

**Buscar alumnos por nombre:**

```text
alumnos_api.php?nombre=Al
```

Consulta:

```sql
SELECT *
FROM alumno
WHERE nombre LIKE ?
ORDER BY apellidos,nombre;
```

**Consultar las asignaturas de un alumno:**

```text
alumnos_api.php?matricula=A001
```

Para ello se realiza un JOIN:

```sql
SELECT
    a.matricula,
    a.nombre,
    a.apellidos,
    a.curso,
    s.codigo,
    s.nombre AS asignatura
FROM alumno a
LEFT JOIN alumno_asignatura aa
    ON aa.matricula=a.matricula
LEFT JOIN asignatura s
    ON s.codigo=aa.codigo_asignatura
WHERE a.matricula=?;
```

`JOIN` permite combinar información de varias tablas relacionadas.

`LEFT JOIN` permite conservar los datos del alumno aunque no tenga asignaturas asociadas.

### 16.3. POST: matricular un alumno

Ejemplo de JSON:

```json
{
    "matricula": "A001",
    "codigo_asignatura": 2
}
```

Primero comprobamos que el alumno exista:

```php
$q = $db->prepare(
    'SELECT matricula FROM alumno WHERE matricula=?'
);

$q->execute([$matricula]);
```

Después comprobamos que exista la asignatura:

```php
$q = $db->prepare(
    'SELECT codigo FROM asignatura WHERE codigo=?'
);

$q->execute([$codigo]);
```

Si alguno de los dos no existe, devolvemos 404.

Si ambos existen, insertamos la matrícula:

```sql
INSERT INTO alumno_asignatura
(matricula,codigo_asignatura)
VALUES (?,?);
```

Si la matrícula ya existe, se devuelve un error 409 de conflicto.

### 16.4. PUT: cambiar de grupo

Ejemplo de JSON:

```json
{
    "matricula": "A001",
    "curso": "2DAW"
}
```

Primero se comprueba que el alumno exista.

Después se ejecuta:

```sql
UPDATE alumno
SET curso=?
WHERE matricula=?;
```

Si el alumno existe, se actualiza el curso y se devuelve un 200.

Si no existe, se devuelve un 404.

### 16.5. DELETE: borrar alumno

Ejemplo de JSON:

```json
{
    "matricula": "A001"
}
```

Consulta:

```sql
DELETE FROM alumno
WHERE matricula=?;
```

Si el alumno no existe, se devuelve un 404.

Si se borra correctamente, se devuelve un 200.

Además, la relación tiene:

```sql
ON DELETE CASCADE
```

Esto significa que al borrar un alumno también se eliminan automáticamente sus relaciones de matrícula.

---

## 17. Probar las peticiones con Postman

Postman es una herramienta que permite enviar peticiones HTTP y comprobar las respuestas de una API.

La URL de productos es:

```text
http://localhost:8080/Ejercicio3/api.php
```

### GET: consultar todos los productos

- Método: GET.
- URL: `http://localhost:8080/Ejercicio3/api.php`.
- Body: vacío.

### GET: consultar un producto

- Método: GET.
- URL: `http://localhost:8080/Ejercicio3/api.php?id=1`.
- Body: vacío.

### GET: buscar por categoría

- Método: GET.
- URL: `http://localhost:8080/Ejercicio3/api.php?categoria=Informatica`.

### GET: buscar por proveedor

- Método: GET.
- URL: `http://localhost:8080/Ejercicio3/api.php?proveedor=Logitech`.

### POST: insertar producto

- Método: POST.
- URL: `http://localhost:8080/Ejercicio3/api.php`.
- Body: `raw`.
- Tipo: JSON.

```json
{
    "nombre": "Webcam",
    "precio": 35.9,
    "imagen_url": "https://example.com/webcam.jpg",
    "categoria": "Informatica",
    "proveedor": "Logitech"
}
```

### PUT: modificar producto

- Método: PUT.
- URL: `http://localhost:8080/Ejercicio3/api.php`.
- Body: `raw`.
- Tipo: JSON.

```json
{
    "id": 1,
    "nombre": "Teclado mecánico",
    "precio": 39.9
}
```

### DELETE: borrar producto

- Método: DELETE.
- URL: `http://localhost:8080/Ejercicio3/api.php`.
- Body: `raw`.
- Tipo: JSON.

```json
{
    "id": 1
}
```

### Guardar las peticiones

Para guardar las pruebas:

1. Abrir Postman.
2. Crear una colección llamada `Ejercicio 3 PHP`.
3. Crear una petición para cada método.
4. Seleccionar el método HTTP correspondiente.
5. Introducir la URL.
6. Añadir el JSON cuando sea necesario.
7. Pulsar Send.
8. Guardar cada petición en la colección.

Conviene probar también:

- Un producto que no existe.
- Un POST sin campos obligatorios.
- Un PUT con un identificador inexistente.
- Un DELETE con un identificador inexistente.

Así comprobamos las respuestas de error.

---

## 18. Códigos HTTP que debemos conocer

| Código | Significado |
|---|---|
| 200 | Operación correcta. |
| 400 | Datos incorrectos o incompletos. |
| 404 | Producto, alumno o recurso no encontrado. |
| 405 | Método HTTP no permitido. |
| 409 | Conflicto, como una matrícula duplicada. |
| 500 | Error interno del servidor. |
| 502 | No se ha podido contactar con otro servicio. |

---

## 19. Resumen de funciones y conceptos para estudiar

| Elemento | Función |
|---|---|
| `$_SERVER['REQUEST_METHOD']` | Obtiene el método HTTP utilizado. |
| `$_GET` | Recoge parámetros de la URL. |
| `$_POST` | Recoge datos enviados mediante formulario POST. |
| `$_REQUEST` | Recoge parámetros de GET, POST y cookies, según configuración. |
| `$_FILES` | Recoge archivos enviados por formulario. |
| `file_get_contents()` | Lee un archivo, flujo o recurso URL. |
| `php://input` | Permite leer el cuerpo bruto de una petición HTTP. |
| `json_encode()` | Convierte datos PHP a JSON. |
| `json_decode()` | Convierte JSON a datos PHP. |
| `json_decode(..., true)` | Devuelve el JSON como array asociativo. |
| `header()` | Envía cabeceras HTTP. |
| `http_response_code()` | Establece el código HTTP de respuesta. |
| `prepare()` | Prepara una consulta SQL. |
| `execute()` | Ejecuta la consulta preparada. |
| `fetch()` | Recupera un registro. |
| `fetchAll()` | Recupera todos los registros. |
| `PDO::FETCH_CLASS` | Recupera resultados como objetos. |
| `INSERT INTO` | Inserta registros. |
| `SELECT` | Consulta registros. |
| `UPDATE` | Modifica registros. |
| `DELETE FROM` | Elimina registros. |
| `WHERE` | Establece una condición. |
| `LIKE` | Permite buscar coincidencias de texto. |
| `JOIN` | Combina información de varias tablas. |
| `foreach` | Recorre arrays. |
| `fopen()` | Abre un archivo o flujo. |
| `fputcsv()` | Escribe una fila CSV. |
| `str_getcsv()` | Convierte una línea CSV en un array. |
| `array_map()` | Aplica una función a los elementos de un array. |
| `array_shift()` | Extrae el primer elemento de un array. |
| `array_combine()` | Combina dos arrays en uno asociativo. |
| `stream_get_contents()` | Lee el contenido de un flujo. |
| `stream_context_create()` | Crea opciones para una petición o flujo. |
| `filter_var()` | Valida o filtra datos. |
| `FILTER_VALIDATE_URL` | Comprueba si una cadena tiene formato de URL válido. |
| `rowCount()` | Devuelve el número de filas afectadas. |
| `lastInsertId()` | Devuelve el último identificador generado. |

---

## 20. Preguntas típicas de examen

**1. ¿Qué es una API REST?**

Es una interfaz que permite a un cliente comunicarse con un servidor mediante peticiones HTTP.

**2. ¿Para qué sirve GET?**

Para consultar información.

**3. ¿Para qué sirve POST?**

Para crear un recurso nuevo.

**4. ¿Para qué sirve PUT?**

Para modificar un recurso existente.

**5. ¿Para qué sirve DELETE?**

Para eliminar un recurso.

**6. ¿Qué diferencia hay entre GET y POST?**

GET envía los parámetros en la URL; POST envía los datos en el cuerpo de la petición.

**7. ¿Por qué PUT y DELETE utilizan php://input?**

Porque PHP no rellena automáticamente `$_POST` con los datos enviados en el cuerpo de esas peticiones.

**8. ¿Para qué sirve json_decode()?**

Para transformar una cadena JSON en un valor PHP, como un array u objeto.

**9. ¿Para qué sirve json_encode()?**

Para convertir datos PHP en una cadena JSON.

**10. ¿Qué hace PDO::FETCH_CLASS?**

Permite recuperar los resultados de una consulta como objetos.

**11. ¿Qué hace file_get_contents('php://input')?**

Lee el cuerpo bruto de una petición HTTP.

**12. ¿Para qué sirve HTTP 404?**

Indica que el recurso solicitado no se ha encontrado.

**13. ¿Para qué sirve HTTP 200?**

Indica que la operación se ha realizado correctamente.

**14. ¿Qué hace rowCount()?**

Devuelve el número de filas afectadas por una operación SQL.

**15. ¿Para qué sirve Postman?**

Para probar peticiones HTTP y comprobar las respuestas de una API.

**16. ¿Qué hace fputcsv()?**

Escribe datos en formato CSV.

**17. ¿Qué hace str_getcsv()?**

Convierte una línea CSV en un array.

**18. ¿Qué hace array_combine()?**

Combina las claves de un array con los valores de otro.

**19. ¿Qué es un cliente web?**

Es la parte de una aplicación que envía peticiones a un servidor y recibe sus respuestas.

**20. ¿Por qué comprobamos si existe un producto antes de actualizarlo?**

Para evitar modificar un recurso inexistente y devolver un error 404 cuando no se encuentra.

---

## 21. Esquema general para recordar el ejercicio

```text
                 CLIENTE
                    |
                    v
              PETICIÓN HTTP
                    |
          -----------------------
          |         |           |
          GET      POST       PUT/DELETE
          |         |           |
          v         v           v
       CONSULTA    ALTA      MODIFICAR/
       PRODUCTOS   PRODUCTO    BORRAR
          |         |           |
          -----------------------
                    |
                    v
                api.php
                    |
                    v
               BASE DE DATOS
                    |
                    v
              RESPUESTA JSON
                    |
                    v
                  CLIENTE
```

Para la conversión de formatos:

```text
BASE DE DATOS
      |
      v
OBJETOS PHP
      |
      v
     CSV
      |
      v
ARRAY PHP
      |
      v
    JSON
```

**Idea principal del ejercicio:** aprender a crear y utilizar una API REST que trabaja con productos, recibe peticiones HTTP, consulta o modifica la base de datos y devuelve respuestas JSON. Además, practicar la conversión entre objetos, CSV y JSON y crear un cliente que se comunique con el servidor.