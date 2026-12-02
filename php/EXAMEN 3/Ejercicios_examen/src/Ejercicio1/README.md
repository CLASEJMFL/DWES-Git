# EJERCICIO 1 — ACCESO A BASES DE DATOS CON PHP Y PDO

## 1. Objetivo del ejercicio

El objetivo es crear una aplicación web en PHP que permita trabajar con una base de datos MySQL.

En este ejercicio practicamos:

- Establecer una conexión con una base de datos.
- Gestionar excepciones cuando se produce un error de conexión.
- Insertar registros (alta).
- Consultar y mostrar registros.
- Modificar registros (actualización).
- Eliminar registros (baja).
- Recibir información mediante formularios `POST`.
- Utilizar `GET` para seleccionar una página del listado.
- Limitar el número de resultados con `LIMIT`.
- Leer información de un archivo CSV.
- Pasar información de CSV a un formulario.
- Convertir información de la base de datos a formato JSON.

La aplicación utiliza una base de datos llamada `acceso` y una tabla llamada `alumno`.

---

## 2. Estructura de archivos

Los archivos del ejercicio están organizados de esta manera:

```text
Ejercicio1/
│
├── index.php
├── accion.php
├── editar.php
├── importar.php
├── exportar_json.php
├── csv_formulario.php
├── alumnos.csv
└── README.md
```

Cada archivo tiene una responsabilidad:

| Archivo | Función |
|---|---|
| `index.php` | Página principal. Muestra alumnos y formularios. |
| `accion.php` | Ejecuta las operaciones de alta, actualización y borrado. |
| `editar.php` | Recupera un alumno y muestra sus datos para modificarlos. |
| `importar.php` | Lee un CSV e inserta sus datos en MySQL. |
| `exportar_json.php` | Obtiene los alumnos de la base de datos y los convierte a JSON. |
| `csv_formulario.php` | Lee el CSV y muestra sus datos en un formulario. |
| `alumnos.csv` | Archivo de ejemplo con alumnos y calificaciones. |

También se utiliza `config.php`, que está en la carpeta `src` y contiene la función de conexión a la base de datos.

---

## 3. Creación de la base de datos

La base de datos se crea desde el archivo `init.sql`.

Primero creamos la base de datos:

```sql
CREATE DATABASE IF NOT EXISTS acceso;
```

- `CREATE DATABASE`: crea una base de datos.
- `IF NOT EXISTS`: evita intentar crearla de nuevo si ya existe.
- `acceso`: nombre de la base de datos.

Después seleccionamos esa base de datos:

```sql
USE acceso;
```

`USE` indica a MySQL que las siguientes instrucciones se ejecutarán dentro de esa base de datos.

### Creación de la tabla

```sql
CREATE TABLE IF NOT EXISTS alumno (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    calificacion DECIMAL(4,2) NOT NULL
);
```

Explicación de los campos:

- `id`: identificador de cada alumno.
- `INT`: indica que el dato es un número entero.
- `AUTO_INCREMENT`: genera automáticamente un identificador nuevo.
- `PRIMARY KEY`: establece el campo como clave primaria.
- `nombre`: almacena el nombre del alumno.
- `VARCHAR(80)`: permite almacenar texto de hasta 80 caracteres.
- `calificacion`: almacena la nota.
- `DECIMAL(4,2)`: permite guardar números decimales, como 8.50.
- `NOT NULL`: obliga a que el campo tenga un valor.

### Insertar los diez registros iniciales

```sql
INSERT INTO alumno (nombre, calificacion) VALUES
('Ana',8.50),
('Luis',6.70),
('Marta',9.20),
('Pedro',5.50),
('Lucia',7.80),
('Carlos',4.50),
('Sofia',9.80),
('David',6.20),
('Elena',8.10),
('Pablo',7.00);
```

`INSERT INTO` sirve para introducir nuevos registros en una tabla.

En este caso, la tabla comienza con diez alumnos de ejemplo.

**Importante:** los diez registros son los datos iniciales. La aplicación permite insertar más alumnos, por lo que la tabla puede terminar teniendo más de diez registros. Para mostrar solo diez por página utilizamos `LIMIT`.

---

## 4. Conexión con la base de datos: config.php

Antes de realizar consultas necesitamos conectarnos a MySQL.

La conexión se encuentra en `src/config.php`.

```php
const DB_HOST = 'db';
const DB_USER = 'root';
const DB_PASS = 'root';
```

Estas constantes guardan los datos necesarios para conectarnos:

- `DB_HOST`: servidor de la base de datos. En Docker se llama `db`.
- `DB_USER`: usuario de MySQL.
- `DB_PASS`: contraseña de MySQL.

### Función conectar()

```php
function conectar(string $base): PDO {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname={$base};charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );

        return $pdo;

    } catch (PDOException $e) {
        http_response_code(500);

        throw new RuntimeException(
            'No se pudo establecer la conexión con la base de datos.',
            0,
            $e
        );
    }
}
```

**¿Qué es PDO?**

PDO significa PHP Data Objects. Es una forma de conectar PHP con diferentes sistemas de bases de datos y ejecutar consultas SQL.

**¿Qué hace `new PDO()`?**

Crea el objeto que representa la conexión con MySQL.

Recibe:

1. El servidor.
2. El nombre de la base de datos.
3. El usuario.
4. La contraseña.
5. Las opciones de configuración.

**¿Qué es `try` y `catch`?**

Se utilizan para controlar excepciones.

- `try`: contiene el código que puede producir un error.
- `catch`: captura el error si se produce.

En este ejercicio, si falla la conexión, se captura una excepción `PDOException`.

**¿Qué significa `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`?**

Indica que PDO debe generar excepciones cuando se produzca un error en una consulta SQL.

Así podemos controlar los errores mediante `try` y `catch`.

**¿Qué significa `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC`?**

Hace que los resultados de las consultas se devuelvan como arrays asociativos.

Por ejemplo:

```php
$alumno['nombre'];
$alumno['calificacion'];
```

**¿Qué hace `return $pdo`?**

Devuelve el objeto de conexión para poder utilizarlo en el resto del código.

### ¿Cómo utilizamos la conexión?

En los archivos que necesitan acceder a la base de datos escribimos:

```php
require_once __DIR__ . '/../config.php';

$db = conectar('acceso');
```

- `require_once`: incluye el archivo una sola vez.
- `__DIR__`: obtiene la ruta de la carpeta actual.
- `conectar('acceso')`: establece la conexión con esa base de datos.
- `$db`: almacena el objeto PDO.

La conexión se crea cuando se ejecuta cada petición PHP. Dentro de esa petición reutilizamos el mismo objeto `$db` para realizar las consultas.

---

## 5. Página principal: index.php

Es la página principal de la aplicación.

Sus funciones son:

- Conectarse a la base de datos.
- Consultar los alumnos.
- Mostrar los resultados en una tabla.
- Mostrar un formulario de alta.
- Permitir editar o borrar alumnos.
- Permitir importar un CSV.
- Mostrar los enlaces para obtener CSV y JSON.

### 5.1. Recibir el número de página mediante GET

```php
$pagina = max(1, (int)($_GET['pagina'] ?? 1));
```

Aquí utilizamos `GET`.

`GET` permite recibir información a través de la URL.

Por ejemplo:

```text
index.php?pagina=2
```

En PHP podemos acceder a ese dato mediante:

```php
$_GET['pagina'];
```

En este caso:

- `$_GET` recoge los parámetros de la URL.
- `?? 1` establece 1 como valor por defecto.
- `(int)` convierte el valor a entero.
- `max(1, ...)` evita que la página sea inferior a 1.

### 5.2. Utilizar LIMIT y OFFSET

```php
$limite = 10;
$desplazamiento = ($pagina - 1) * $limite;
```

`LIMIT` limita el número de registros que devuelve una consulta.

`OFFSET` indica desde qué registro comenzamos a mostrar los resultados.

Ejemplo:

```sql
SELECT * FROM alumno LIMIT 10;
```

Esta consulta devuelve como máximo diez alumnos.

Para utilizar páginas:

```sql
SELECT * FROM alumno
ORDER BY id
LIMIT 10 OFFSET 10;
```

Esta consulta muestra diez registros a partir del undécimo.

La aplicación calcula automáticamente el desplazamiento:

- Página 1: `LIMIT 10 OFFSET 0`.
- Página 2: `LIMIT 10 OFFSET 10`.
- Página 3: `LIMIT 10 OFFSET 20`.

La consulta utilizada en el ejercicio es:

```php
$stmt = $db->prepare(
    'SELECT id,nombre,calificacion
     FROM alumno
     ORDER BY id
     LIMIT :limite OFFSET :offset'
);

$stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
$stmt->bindValue(':offset', $desplazamiento, PDO::PARAM_INT);

$stmt->execute();

$alumnos = $stmt->fetchAll();
```

Explicación:

- `prepare()`: prepara la consulta SQL.
- `:limite`: parámetro que representa el número máximo de registros.
- `:offset`: parámetro que representa desde qué posición empezamos.
- `bindValue()`: asocia un valor a cada parámetro.
- `PDO::PARAM_INT`: indica que el parámetro es un entero.
- `execute()`: ejecuta la consulta.
- `fetchAll()`: recoge todos los registros devueltos.

Utilizamos `ORDER BY id` para ordenar los alumnos por su identificador.

### 5.3. Contar los registros

```php
$total = (int)$db->query(
    'SELECT COUNT(*) FROM alumno'
)->fetchColumn();
```

- `COUNT(*)`: cuenta todos los registros.
- `query()`: ejecuta directamente una consulta SQL.
- `fetchColumn()`: obtiene el valor de la primera columna del resultado.

Se utiliza para mostrar cuántos alumnos existen.

### 5.4. Mostrar los alumnos

```php
foreach ($alumnos as $a) {
    echo $a['nombre'];
}
```

`foreach` recorre todos los elementos de un array.

En este caso, `$alumnos` contiene los registros recuperados de MySQL y `$a` representa cada alumno.

Para mostrar los datos en HTML utilizamos:

```php
htmlspecialchars($a['nombre']);
```

`htmlspecialchars()` convierte caracteres especiales para que no se interpreten como código HTML. Es una medida importante al mostrar datos recibidos de formularios o bases de datos.

### 5.5. Enlace a la página siguiente

```php
<a href="?pagina=<?= $pagina+1 ?>">
    Siguiente página
</a>
```

Al pulsar el enlace se envía el número de página por GET.

Así podemos cambiar de página sin utilizar un formulario POST.

---

## 6. Formularios y método POST

Para insertar, actualizar y borrar utilizamos formularios HTML con el método `POST`.

Ejemplo:

```html
<form method="post" action="accion.php">
    <input type="hidden" name="accion" value="alta">

    <label>Nombre</label>
    <input name="nombre" required>

    <label>Calificación</label>
    <input name="calificacion" type="number" required>

    <button>Insertar</button>
</form>
```

Explicación:

- `form`: crea un formulario.
- `method="post"`: envía los datos mediante POST.
- `action="accion.php"`: indica el archivo que recibirá los datos.
- `name`: identifica cada dato que se envía.
- `required`: obliga a rellenar el campo.
- `type="number"`: permite introducir números.
- `type="hidden"`: envía un dato que no se muestra en pantalla.

### ¿Cómo recogemos los datos?

En PHP:

```php
$nombre = $_POST['nombre'];
$nota = $_POST['calificacion'];
```

`$_POST` es una variable superglobal que permite recuperar los datos enviados mediante un formulario POST.

También utilizamos:

```php
$_POST['accion'];
```

Para saber qué operación quiere realizar el usuario.

**Diferencia entre GET y POST:**

- GET: los datos se envían en la URL. En este ejercicio se utiliza para elegir la página y para recuperar el identificador del alumno que vamos a editar.
- POST: los datos se envían en el cuerpo de la petición. Se utiliza para las operaciones de alta, actualización y borrado.

---

## 7. Operaciones CRUD: accion.php

CRUD representa las cuatro operaciones principales que se realizan sobre una base de datos:

- Create: crear.
- Read: consultar.
- Update: actualizar.
- Delete: eliminar.

En este ejercicio, las consultas de lectura se realizan principalmente en `index.php` y las operaciones de escritura se gestionan desde `accion.php`.

### 7.1. Recibir la acción

```php
$accion = $_POST['accion'] ?? '';
```

Recuperamos el valor del campo oculto `accion`.

Dependiendo del botón o formulario, puede ser:

- `alta`
- `editar`
- `actualizar`
- `borrar`

Después utilizamos condiciones `if` y `elseif` para ejecutar la operación correspondiente.

### 7.2. Alta: INSERT INTO

```php
$nombre = trim($_POST['nombre'] ?? '');

$nota = filter_var(
    $_POST['calificacion'] ?? null,
    FILTER_VALIDATE_FLOAT
);
```

- `trim()`: elimina espacios al principio y al final del texto.
- `filter_var()`: permite validar el dato recibido.
- `FILTER_VALIDATE_FLOAT`: comprueba que la calificación sea un número decimal válido.

Después comprobamos que los datos sean correctos:

```php
if (
    $nombre === '' ||
    $nota === false ||
    $nota < 0 ||
    $nota > 10
) {
    throw new InvalidArgumentException(
        'Nombre o calificación no válidos.'
    );
}
```

Si los datos son válidos, realizamos el INSERT:

```php
$q = $db->prepare(
    'INSERT INTO alumno(nombre,calificacion)
     VALUES(:n,:c)'
);

$q->execute([
    ':n' => $nombre,
    ':c' => $nota
]);
```

- `INSERT INTO`: introduce un registro nuevo.
- `prepare()`: prepara la consulta.
- `execute()`: ejecuta la consulta y proporciona los valores.

Utilizamos parámetros para no concatenar directamente los datos recibidos en la consulta SQL.

### 7.3. Actualización: UPDATE

Para modificar un registro utilizamos:

```sql
UPDATE alumno
SET nombre = ?, calificacion = ?
WHERE id = ?;
```

- `UPDATE`: indica la tabla que vamos a modificar.
- `SET`: establece los nuevos valores.
- `WHERE`: indica qué registro queremos modificar.

En PHP:

```php
$q = $db->prepare(
    'UPDATE alumno
     SET nombre=:n, calificacion=:c
     WHERE id=:id'
);

$q->execute([
    ':n' => trim($_POST['nombre'] ?? ''),
    ':c' => (float)($_POST['calificacion'] ?? -1),
    ':id' => (int)($_POST['id'] ?? 0)
]);
```

El identificador es fundamental porque permite modificar únicamente el alumno seleccionado.

### 7.4. Eliminación: DELETE

Para eliminar un registro utilizamos:

```sql
DELETE FROM alumno WHERE id = ?;
```

En PHP:

```php
$q = $db->prepare(
    'DELETE FROM alumno WHERE id=:id'
);

$q->execute([
    ':id' => (int)($_POST['id'] ?? 0)
]);
```

- `DELETE FROM`: elimina registros de una tabla.
- `WHERE`: indica qué registro se elimina.
- `id`: identifica al alumno que queremos borrar.

**Importante:** nunca debemos olvidar el `WHERE` en una consulta DELETE, porque sin esa condición podríamos borrar todos los registros de la tabla.

### 7.5. Redirección después de las operaciones

```php
header('Location: index.php');
exit;
```

`header()` permite enviar una cabecera HTTP.

En este caso redirige al usuario a la página principal después de realizar la operación.

`exit` detiene la ejecución del archivo PHP.

Así, después de insertar, actualizar o borrar, volvemos al listado actualizado.

---

## 8. Modificar un alumno: editar.php

Este archivo permite recuperar los datos de un alumno y mostrarlos en un formulario para modificarlos.

### 8.1. Recibir el identificador por GET

```php
$id = (int)($_GET['id'] ?? 0);
```

El identificador llega mediante la URL.

Por ejemplo:

```text
editar.php?id=3
```

### 8.2. Buscar el alumno

```php
$q = $db->prepare(
    'SELECT * FROM alumno WHERE id=?'
);

$q->execute([$id]);

$a = $q->fetch();
```

- `SELECT`: consulta información.
- `WHERE id=?`: busca el alumno con ese identificador.
- `execute()`: ejecuta la consulta.
- `fetch()`: devuelve un único registro.

Si no encuentra el alumno:

```php
if (!$a) {
    http_response_code(404);
    exit('Alumno no encontrado');
}
```

`http_response_code(404)` establece el código HTTP 404, que significa que el recurso no se ha encontrado.

### 8.3. Mostrar los datos en el formulario

```php
<input
    name="nombre"
    value="<?= htmlspecialchars($a['nombre'], ENT_QUOTES) ?>"
>
```

El atributo `value` permite mostrar el nombre que ya tenía el alumno.

El formulario envía los nuevos datos por POST a `accion.php`, indicando:

```html
<input type="hidden" name="accion" value="actualizar">
```

Así `accion.php` sabe que debe ejecutar un UPDATE.

---

## 9. Importar CSV a MySQL: importar.php

Un archivo CSV almacena información en forma de filas y columnas, normalmente separadas por comas.

Ejemplo de `alumnos.csv`:

```csv
nombre,calificacion
Ana,8.50
Luis,6.70
Marta,9.20
Pedro,5.50
```

El objetivo es leer ese archivo e introducir sus datos en la tabla `alumno`.

### 9.1. Recibir el archivo

```php
$_FILES['csv']
```

`$_FILES` es una variable superglobal que permite acceder a los archivos enviados mediante un formulario.

Para subir archivos, el formulario necesita:

```html
<form
    method="post"
    action="importar.php"
    enctype="multipart/form-data"
>
```

`multipart/form-data` permite enviar archivos desde un formulario HTML.

Comprobamos que el archivo se haya recibido correctamente:

```php
if (
    !isset($_FILES['csv']) ||
    $_FILES['csv']['error'] !== UPLOAD_ERR_OK
) {
    throw new RuntimeException(
        'No se ha recibido el CSV.'
    );
}
```

### 9.2. Abrir el archivo

```php
$f = fopen($_FILES['csv']['tmp_name'], 'r');
```

- `fopen()`: abre un archivo.
- `tmp_name`: contiene la ruta temporal del archivo subido.
- `'r'`: indica que queremos leerlo.

### 9.3. Leer el CSV

```php
while (($fila = fgetcsv($f)) !== false) {
    // Procesar cada fila.
}
```

`fgetcsv()` lee una línea del archivo CSV y la convierte en un array.

Por ejemplo, una línea:

```csv
Ana,8.50
```

Se transforma en:

```php
$fila[0] = 'Ana';
$fila[1] = '8.50';
```

El código omite la primera fila cuando contiene los encabezados `nombre,calificacion`.

También comprueba que la fila tenga los datos necesarios y que la calificación sea numérica.

### 9.4. Insertar los datos

```php
$insert = $db->prepare(
    'INSERT INTO alumno(nombre,calificacion)
     VALUES(?,?)'
);

$insert->execute([
    trim($fila[0]),
    (float)$fila[1]
]);
```

Cada fila válida del CSV se inserta en la tabla.

### 9.5. Utilizar transacciones

```php
$db->beginTransaction();
```

Inicia una transacción.

Cuando se termina correctamente:

```php
$db->commit();
```

Confirma los cambios realizados.

Si ocurre un error:

```php
$db->rollBack();
```

Deshace los cambios de la transacción.

Esto permite evitar que una importación fallida deje una parte de los datos insertada y otra parte sin insertar.

Finalmente:

```php
fclose($f);
```

Cierra el archivo que habíamos abierto.

---

## 10. Pasar de CSV a formulario: csv_formulario.php

Este archivo muestra cómo leer un CSV y presentar su contenido en una página HTML.

Primero establecemos la ruta:

```php
$ruta = __DIR__ . '/alumnos.csv';
```

`__DIR__` obtiene la ruta de la carpeta donde se encuentra el archivo PHP.

Después abrimos el CSV:

```php
$f = fopen($ruta, 'r');
```

Leemos la cabecera:

```php
$cabecera = fgetcsv($f);
```

Y recorremos las filas:

```php
while (($fila = fgetcsv($f)) !== false) {
    $filas[] = [
        'nombre' => $fila[0] ?? '',
        'calificacion' => $fila[1] ?? ''
    ];
}
```

Aquí utilizamos un array asociativo.

Cada alumno queda representado mediante sus campos:

```php
[
    'nombre' => 'Ana',
    'calificacion' => '8.50'
]
```

Después recorremos el array con `foreach` y mostramos cada dato en un formulario HTML.

```php
foreach ($filas as $i => $fila) {
    // Mostrar los datos de cada alumno.
}
```

Los campos tienen el atributo `readonly`, por lo que se muestran los datos, pero no se pueden modificar desde ese formulario.

Este archivo sirve para practicar el paso:

**CSV → PHP (array) → formulario HTML.**

---

## 11. Convertir los datos a JSON: exportar_json.php

JSON es un formato de intercambio de información que permite representar datos estructurados.

Se utiliza mucho para comunicar aplicaciones y servicios web.

En este ejercicio obtenemos los alumnos de MySQL y los convertimos a JSON.

### 11.1. Indicar el tipo de contenido

```php
header('Content-Type: application/json; charset=utf-8');
```

Indica al navegador que la respuesta contiene datos JSON y utiliza codificación UTF-8.

### 11.2. Consultar los alumnos

```php
$db = conectar('acceso');

$alumnos = $db->query(
    'SELECT id,nombre,calificacion
     FROM alumno
     ORDER BY id'
)->fetchAll();
```

- `query()`: ejecuta una consulta SQL.
- `SELECT`: recupera los datos.
- `fetchAll()`: obtiene todos los registros.

### 11.3. Convertir a JSON

```php
echo json_encode(
    $alumnos,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);
```

`json_encode()` transforma un array u objeto PHP en una cadena JSON.

Opciones utilizadas:

- `JSON_PRETTY_PRINT`: organiza el JSON para que sea más fácil de leer.
- `JSON_UNESCAPED_UNICODE`: permite mostrar correctamente caracteres especiales y letras con tilde.

Ejemplo del resultado:

```json
[
    {
        "id": 1,
        "nombre": "Ana",
        "calificacion": 8.5
    },
    {
        "id": 2,
        "nombre": "Luis",
        "calificacion": 6.7
    }
]
```

Este archivo permite practicar el paso:

**Base de datos → array PHP → JSON.**

En el proyecto, la importación CSV introduce los datos en MySQL y la exportación JSON obtiene los registros de esa base de datos.

---

## 12. Manejo de errores y excepciones

En varios archivos utilizamos `try` y `catch`.

Ejemplo:

```php
try {
    $db = conectar('acceso');

    // Consultas SQL.
    
} catch (Throwable $e) {
    http_response_code(400);

    echo 'Error: ' . htmlspecialchars(
        $e->getMessage()
    );
}
```

`try` contiene las instrucciones que pueden provocar errores.

`catch` captura el error y permite gestionarlo sin que la aplicación termine mostrando directamente un error técnico sin controlar.

En el proyecto encontramos:

- `PDOException`: errores relacionados con PDO y la base de datos.
- `RuntimeException`: errores de ejecución, como no poder leer un archivo.
- `InvalidArgumentException`: datos que no cumplen las condiciones esperadas.
- `Throwable`: permite capturar excepciones y errores de PHP.

También utilizamos códigos HTTP:

| Código | Significado |
|---|---|
| 200 | Petición correcta. |
| 400 | Error en los datos enviados. |
| 404 | Registro no encontrado. |
| 500 | Error interno del servidor. |

---

## 13. Cómo ejecutar el ejercicio

El proyecto utiliza Docker para ejecutar PHP y MySQL.

Desde la carpeta principal del proyecto ejecutamos:

```bash
docker compose up --build -d
```

Esto inicia los contenedores.

Después abrimos:

```text
http://localhost:8080
```

Y entramos en:

```text
http://localhost:8080/Ejercicio1/
```

Para detener los contenedores:

```bash
docker compose down
```

Si queremos borrar los datos de MySQL y volver a crear las bases de datos desde cero:

```bash
docker compose down -v
docker compose up --build -d
```

**Atención:** `docker compose down -v` elimina los datos almacenados en el volumen de Docker.

---

## 14. Resumen para estudiar el ejercicio

Estas son las instrucciones y funciones más importantes que debemos saber explicar y utilizar.

| Elemento | Para qué sirve |
|---|---|
| `new PDO()` | Crear la conexión con la base de datos. |
| `try` | Ejecutar código que puede generar excepciones. |
| `catch` | Capturar y controlar errores. |
| `require_once` | Incluir un archivo una sola vez. |
| `$_GET` | Recoger datos enviados por URL. |
| `$_POST` | Recoger datos enviados por formulario POST. |
| `$_FILES` | Recoger archivos enviados por formulario. |
| `prepare()` | Preparar una consulta SQL. |
| `bindValue()` | Asociar valores a parámetros de una consulta. |
| `execute()` | Ejecutar una consulta preparada. |
| `fetch()` | Recuperar un registro. |
| `fetchAll()` | Recuperar todos los registros del resultado. |
| `fetchColumn()` | Recuperar el valor de una columna. |
| `query()` | Ejecutar directamente una consulta SQL. |
| `INSERT INTO` | Insertar registros. |
| `SELECT` | Consultar registros. |
| `UPDATE` | Modificar registros. |
| `DELETE FROM` | Eliminar registros. |
| `WHERE` | Establecer una condición. |
| `ORDER BY` | Ordenar los resultados. |
| `LIMIT` | Limitar el número de registros devueltos. |
| `OFFSET` | Indicar desde qué registro empezar. |
| `foreach` | Recorrer arrays. |
| `fopen()` | Abrir archivos. |
| `fgetcsv()` | Leer filas de un CSV. |
| `fputcsv()` | Escribir filas en un CSV. |
| `fclose()` | Cerrar un archivo. |
| `json_encode()` | Convertir datos PHP a JSON. |
| `json_decode()` | Convertir JSON a datos PHP. |
| `header()` | Enviar cabeceras HTTP o redirigir. |
| `http_response_code()` | Establecer el código de respuesta HTTP. |
| `htmlspecialchars()` | Mostrar texto evitando que se interprete como HTML. |
| `beginTransaction()` | Iniciar una transacción. |
| `commit()` | Confirmar una transacción. |
| `rollBack()` | Deshacer una transacción. |

## 15. Preguntas típicas que pueden entrar en el examen

**1. ¿Para qué sirve PDO?**

Para conectar PHP con una base de datos y ejecutar consultas SQL.

**2. ¿Cómo controlamos los errores de conexión?**

Utilizando `try` y `catch`, capturando la excepción `PDOException`.

**3. ¿Qué diferencia hay entre GET y POST?**

GET envía los parámetros en la URL. POST envía los datos en el cuerpo de la petición.

**4. ¿Qué hace LIMIT?**

Limita el número máximo de registros que devuelve una consulta SQL.

**5. ¿Para qué sirve OFFSET?**

Indica desde qué posición se empiezan a recuperar los registros.

**6. ¿Qué diferencia hay entre fetch() y fetchAll()?**

`fetch()` recupera un registro; `fetchAll()` recupera todos los registros del resultado.

**7. ¿Qué hace prepare()?**

Prepara una consulta SQL para poder ejecutarla utilizando parámetros.

**8. ¿Qué hace execute()?**

Ejecuta la consulta preparada y le proporciona los valores correspondientes.

**9. ¿Cómo insertamos un alumno?**

Utilizando `INSERT INTO`.

**10. ¿Cómo modificamos un alumno?**

Utilizando `UPDATE` y normalmente una condición `WHERE` para seleccionar el registro.

**11. ¿Cómo eliminamos un alumno?**

Utilizando `DELETE FROM` con una condición `WHERE`.

**12. ¿Cómo leemos un archivo CSV?**

Utilizando `fopen()` para abrirlo y `fgetcsv()` para leer sus filas.

**13. ¿Cómo convertimos un array PHP a JSON?**

Utilizando `json_encode()`.

**14. ¿Para qué sirve foreach?**

Para recorrer los elementos de un array.

**15. ¿Para qué sirve header('Location: index.php')?**

Para redirigir al usuario a otra página.

---

## 16. Esquema general del funcionamiento

```text
USUARIO
   |
   v
index.php
   |
   v
config.php
   |
   v
CONEXIÓN PDO
   |
   v
BASE DE DATOS MYSQL
   |
   +---- SELECT ----> Mostrar alumnos
   |
   +---- INSERT ----> Alta de alumno
   |
   +---- UPDATE ----> Modificar alumno
   |
   +---- DELETE ----> Eliminar alumno
   |
   +---- LIMIT -----> Mostrar máximo 10 registros
   |
   +---- CSV -------> Importar alumnos
   |
   +---- JSON ------> Exportar información
```

**Idea principal del ejercicio:** aprender a conectar PHP con MySQL, realizar operaciones CRUD, controlar errores y trabajar con información procedente de formularios y archivos CSV para finalmente poder mostrarla o exportarla en formato JSON.