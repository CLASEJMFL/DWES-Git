# Guía de estudio del examen de PHP

> **Objetivo:** explicar cómo plantear y resolver los tres tipos de ejercicios del resumen. No están resueltos: encontrarás el orden de trabajo, la estructura que debes preparar, las consultas que necesitas y fragmentos-guía para recordar la sintaxis.

## Material utilizado

- **PDF _Desarrollo Web en Entorno Servidor - PHP_**: especialmente formularios y arrays (apartados 3 y 5), ficheros (8), POO (9), acceso a BBDD (10), MVC (11) y JSON/servicios web (12).
- **ZIP `EXAMEN(2).zip`**: contiene un proyecto de práctica con Docker, una base de datos `ejercicios`, una tabla `alumnos` y ejemplos básicos de listado. Es importante respetar la conexión que ya proporciona.

---

# 0. Antes de empezar: preparar el entorno

## Proyecto del ZIP

La estructura que encontrarás es:

```text
EXAMEN/
├── compose.yaml
├── Dockerfile
├── init.sql
└── src/
    ├── conexion.php
    ├── index.php
    ├── listar.php
    ├── Ejercicio1/index.php
    ├── Ejercicio2/index.php
    └── Ejercicio3/index.php
```

- `compose.yaml`: levanta el servidor web y MySQL.
- `Dockerfile`: prepara PHP con Apache y las extensiones `mysqli`, `pdo` y `pdo_mysql`.
- `init.sql`: crea la base de datos `ejercicios`, la tabla `alumnos` y carga diez alumnos de ejemplo.
- `src/conexion.php`: contiene la conexión PDO ya preparada.
- `src/`: es la carpeta que Apache sirve como web.

### Cómo arrancar el proyecto

Desde una terminal situada en la carpeta `EXAMEN`, ejecuta:

```bash
docker compose up -d --build
```

Abre en el navegador:

```text
http://localhost:8080
```

Para detener los contenedores:

```bash
docker compose down
```

La base de datos del ZIP tiene esta estructura:

| Campo | Tipo / función |
|---|---|
| `id` | Identificador autonumérico y clave primaria |
| `nombre` | Nombre del alumno |
| `nota` | Calificación decimal |
| `modulo` | Módulo |
| `grupo` | Grupo |

Los diez registros iniciales tienen notas del 1 al 10, módulos PHP/Java/HTML/CSS y grupos A/B.

### La conexión que ya tienes

El archivo `src/conexion.php` define `$CONEXION` en mayúsculas y conecta con:

- Host: `db` (nombre del servicio MySQL de Docker; no lo cambies por `localhost` dentro del contenedor web).
- Base de datos: `ejercicios`.
- Usuario y contraseña: `root`.

Inclúyelo desde el archivo que lo necesite:

```php
require_once "conexion.php";
```

Si el PHP está dentro de una subcarpeta, ajusta la ruta relativa. Por ejemplo, desde `src/Ejercicio1/index.php`:

```php
require_once "../conexion.php";
```

**No sustituyas `$CONEXION` por `$conexion`:** PHP distingue mayúsculas y minúsculas en los nombres de variables.

El ZIP ya incluye un listado que utiliza `query()`, `fetchAll(PDO::FETCH_ASSOC)` y `foreach`. Úsalo como referencia de lectura, no como solución de todas las operaciones.

---

# 1. Acceso a bases de datos y CRUD con PHP

En el PDF corresponde al **tema 10, páginas 115–121**. Se trabaja con PDO: conexión, consultas y operaciones sobre tablas.

## 1.1. Orden recomendado para cualquier ejercicio

1. Mira la estructura de la tabla: nombres de campos, tipos y clave primaria.
2. Incluye el archivo de conexión.
3. Decide qué operación SQL necesitas.
4. Recoge los datos del formulario o de la URL.
5. Ejecuta la consulta con PDO.
6. Si es un listado, recupera las filas y recórrelas.
7. Si la operación cambia datos, redirige al listado para ver el resultado actualizado.

## 1.2. Conexión y errores

En un proyecto nuevo, el patrón general es crear un objeto PDO dentro de un `try/catch`. En el ZIP ya está hecho en `conexion.php`, con el modo de errores configurado para lanzar excepciones.

Debes saber reconocer estas partes:

- `new PDO(...)`: intenta establecer la conexión.
- `try`: bloque en el que se intenta conectar o ejecutar la operación.
- `catch (PDOException $e)`: captura errores de PDO.
- `$e->getMessage()`: muestra el detalle del error.
- `PDO::ATTR_ERRMODE` con `PDO::ERRMODE_EXCEPTION`: hace que PDO informe de los errores mediante excepciones.

No crees una segunda conexión si el ejercicio utiliza la del ZIP: incluye `conexion.php` y utiliza `$CONEXION`.

## 1.3. SELECT: consultar y mostrar registros

La idea es:

1. Preparar un `SELECT`.
2. Ejecutarlo.
3. Recuperar las filas.
4. Recorrerlas con `foreach`.
5. Mostrar cada campo en una tabla HTML.

Formas que aparecen en los materiales:

```php
$stmt = $CONEXION->query("SELECT * FROM alumnos");
$alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);
```

`PDO::FETCH_ASSOC` devuelve cada fila como un array asociativo. Por eso se accede a los valores con claves:

```php
$alumno["nombre"]
$alumno["nota"]
```

El ZIP utiliza precisamente este procedimiento en `listar.php` y en los `index.php` de las carpetas de ejercicios.

Al mostrar texto introducido por usuarios, utiliza `htmlspecialchars()` para evitar que se interprete como HTML.

## 1.4. INSERT: insertar un registro

Planteamiento:

1. Crear un formulario HTML con un `name` por cada campo que haya que insertar.
2. Enviar el formulario al PHP que procesa el alta, normalmente con `method="POST"`.
3. Leer los campos mediante `$_POST`.
4. Construir un `INSERT INTO tabla (campos...) VALUES (...)`.
5. Ejecutar la inserción con PDO.
6. Redirigir al listado.

Ejemplo de la forma de un formulario:

```html
<form action="alta.php" method="POST">
    <input type="text" name="nombre">
    <input type="number" step="0.01" name="nota">
    <select name="modulo">
        <option value="PHP">PHP</option>
        <option value="Java">Java</option>
    </select>
    <select name="grupo">
        <option value="A">A</option>
        <option value="B">B</option>
    </select>
    <button type="submit">Guardar</button>
</form>
```

Recuerda: el atributo `name` del HTML es el índice que utilizarás en `$_POST`.

Para los ejercicios reales, es preferible utilizar consultas preparadas (`prepare()` y `execute()`) con parámetros en lugar de concatenar directamente lo que escribe el usuario. Así evitas errores con comillas y reduces el riesgo de inyección SQL.

## 1.5. UPDATE: modificar un registro

La modificación necesita identificar qué fila se va a cambiar. Normalmente se utiliza el `id`.

Flujo habitual:

1. En el listado, cada fila tiene un enlace o botón de modificar que envía el identificador.
2. La página de edición recibe el identificador, normalmente por `GET`.
3. Hace un `SELECT ... WHERE id = ...` para recuperar el registro.
4. Muestra un formulario con los valores actuales.
5. El formulario envía los cambios por `POST`.
6. El PHP de acción ejecuta `UPDATE ... SET ... WHERE id = ...`.
7. Redirige al listado.

No olvides el `WHERE`: sin él podrías actualizar todas las filas de la tabla.

## 1.6. DELETE: borrar un registro

Flujo habitual:

1. En el listado, el botón/enlace de borrar envía el `id` del registro.
2. El PHP que procesa el borrado recupera ese identificador.
3. Ejecuta `DELETE FROM tabla WHERE id = ...`.
4. Redirige al listado.

En el PDF, el ejercicio de CRUD propone un botón de borrado y el ejercicio siguiente añade confirmación. Puedes usar una confirmación en el navegador, pero el borrado real debe realizarse en PHP y en la base de datos.

Para operaciones que modifican datos, es preferible que el borrado se envíe mediante POST y no mediante un enlace GET. Si el enunciado exige expresamente GET, sigue el formato indicado por el profesor.

## 1.7. GET y POST: cuándo utilizar cada uno

- `$_POST["campo"]`: datos enviados por un formulario con `method="POST"`.
- `$_GET["id"]`: parámetros incluidos en la URL, por ejemplo `borrar.php?id=4`.
- `$_REQUEST["campo"]`: reúne datos de GET, POST y COOKIE según la configuración de PHP. Úsalo si el enunciado lo pide; si sabes de dónde viene el dato, es más claro utilizar `$_GET` o `$_POST`.

Comprueba que el dato existe antes de utilizarlo, por ejemplo con `isset()`.

## 1.8. LIMIT y paginación

`LIMIT` limita el número de filas devueltas por un `SELECT`.

- Primera página: empieza en el registro 0 y muestra 10.
- Segunda página: salta los 10 primeros y muestra los 10 siguientes.
- Tercera página: salta 20 y muestra los 10 siguientes.

La forma SQL general es:

```sql
SELECT * FROM alumnos LIMIT cantidad OFFSET desplazamiento;
```

Si el número de página se recibe por GET, el cálculo conceptual es:

```text
pagina = número recibido (si no viene, usar 1)
limite = 10
desplazamiento = (pagina - 1) * limite
```

Ejemplo de URL para la segunda página:

```text
listar.php?pagina=2
```

Pasos para construir la paginación:

1. Recoger `pagina` mediante GET.
2. Darle un valor inicial si no se ha enviado.
3. Calcular el desplazamiento.
4. Consultar con `LIMIT` y `OFFSET`.
5. Mostrar los resultados con `foreach`.
6. Crear un enlace a la página siguiente y, si procede, otro a la anterior.

Para que la paginación sea estable, ordena los resultados, por ejemplo por `id`. Si solo hay diez registros, la segunda página estará vacía; para probarla, inserta más registros o ajusta temporalmente el límite.

## 1.9. Consultas específicas que pueden pedirte

Primero identifica qué tabla y qué columnas contienen la información. Después traduce el enunciado a SQL.

Ejemplos de razonamiento:

- «Clientes que han consumido más de 10 productos»: si existe una tabla de compras o líneas de pedido, tendrás que agrupar por cliente, sumar las unidades y filtrar el resultado agregado con `HAVING`.
- «Clientes de la clase DAW»: si la tabla tiene una columna de clase/curso, utiliza un filtro `WHERE` sobre esa columna.
- «Insertar un registro»: comprueba los campos obligatorios y prepara un `INSERT` con los nombres exactos de las columnas.

No inventes nombres de tablas o campos: utiliza los que aparezcan en el esquema que te dé el profesor. Para condiciones sobre sumas o conteos agrupados, recuerda la diferencia entre `WHERE` (filtra filas antes de agrupar) y `HAVING` (filtra grupos después de agrupar).

### Errores típicos en el ejercicio 1

- Escribir mal la ruta de `require_once`.
- Utilizar `$conexion` cuando el ZIP define `$CONEXION`.
- Olvidar el `WHERE` en UPDATE o DELETE.
- Usar `$_POST` cuando el formulario envía por GET, o al revés.
- No poner `name` a los controles del formulario.
- Calcular mal el `OFFSET` de la paginación.
- No ordenar el listado antes de paginar.
- Concatenar valores de usuario directamente en SQL.

---

# 2. Modelo–Vista–Controlador (MVC)

En el PDF corresponde al **tema 11, páginas 124–134**. La idea fundamental es separar los datos, la interfaz y la lógica que coordina la aplicación.

## 2.1. Qué hace cada parte

| Parte | Responsabilidad | Qué debe contener |
|---|---|---|
| Modelo (`Model`) | Acceder y operar con los datos | Conexión, clases de las tablas, SQL y métodos CRUD |
| Vista (`View`) | Presentar la información | HTML, formularios y presentación de los datos |
| Controlador (`Controller`) | Coordinar la aplicación | Recibir peticiones, llamar al modelo, preparar datos y cargar vistas |

Regla importante del PDF: los enlaces `href` y los `action` de los formularios deben apuntar a controladores. Las vistas se cargan mediante `include` desde los controladores, no se enlazan directamente.

## 2.2. Estructura de carpetas que debes saber montar

```text
proyecto/
├── index.php
├── Model/
│   ├── AlumnosDB.php
│   └── Alumno.php
├── View/
│   ├── index_view.php
│   ├── nuevo_view.php
│   └── editar_view.php
└── Controller/
    ├── index.php
    ├── nuevo.php
    ├── insertar.php
    ├── editar.php
    ├── actualizar.php
    └── borrar.php
```

Los nombres son orientativos: adapta los ficheros a lo que pida el examen.

## 2.3. Modelo: conexión y clase de entidad

El PDF propone una clase de conexión con un método estático `connectDB()` que devuelve la conexión PDO. En el ejemplo del tema se declara abstracta la clase de conexión.

Después se crea una clase por cada tabla. Para la tabla `alumnos`, la clase `Alumno` debería representar sus columnas:

- `id`
- `nombre`
- `nota`
- `modulo`
- `grupo`

La clase de entidad suele tener:

- Atributos privados.
- Constructor para inicializar los atributos.
- Getters y setters.
- Métodos de instancia `insert()`, `update()` y `delete()`.
- Métodos estáticos para recuperar colecciones y un registro por identificador, por ejemplo `getAlumnos()` y `getAlumnoById($id)`.

Diferencia entre métodos:

- **De instancia:** actúan sobre un alumno concreto. Ejemplo conceptual: `$alumno->delete()`.
- **Estáticos/de clase:** no necesitan un objeto previo para hacer la consulta. Ejemplo conceptual: `Alumno::getAlumnos()`.

En el PDF, el modelo abstrae el SQL: el controlador no debería tener que escribir las consultas directamente.

### Qué significa la clase abstracta

En el material, la clase que aparece como abstracta es la clase de conexión a la base de datos. No se instancia directamente; se utiliza su método estático de conexión. Si el enunciado del examen exige además una clase abstracta propia para las entidades, sigue esa indicación concreta y coloca en ella lo común que te pidan. No confundas una clase abstracta con una clase que simplemente tiene atributos privados.

## 2.4. Controlador: coordinar las acciones

El controlador recibe la petición y decide qué hacer.

Ejemplo del flujo de un listado:

1. Incluir el modelo.
2. Pedir al modelo todos los alumnos.
3. Guardar el resultado en un array asociativo `$data`.
4. Incluir la vista correspondiente.

El PDF utiliza este patrón:

```php
require_once '../Model/Alumno.php';
$data['alumnos'] = Alumno::getAlumnos();
include '../View/index_view.php';
```

Para un formulario de alta, el controlador puede limitarse a incluir la vista del formulario.

Para insertar, actualizar o borrar:

1. Incluir el modelo.
2. Recoger los datos de GET o POST.
3. Crear o recuperar el objeto correspondiente.
4. Llamar al método del modelo.
5. Redirigir al controlador del listado.

La redirección se hace con `header("Location: ...")`. No debe haberse enviado HTML ni espacios antes de esa cabecera.

## 2.5. Vista: mostrar datos y formularios

La vista contiene HTML y recibe los datos preparados por el controlador mediante `$data`.

Por ejemplo, si el controlador prepara `$data['alumnos']`, la vista recorre ese array con `foreach` y muestra los campos mediante getters.

La vista puede contener:

- Tabla con el listado.
- Formulario de alta.
- Formulario de edición con los valores actuales.
- Enlaces o botones que apuntan a los controladores.

No metas las consultas SQL en la vista. Tampoco conviertas la vista en el lugar donde se decide toda la lógica del programa.

## 2.6. Si el ejercicio se centra en borrar

Aprende de memoria el recorrido completo:

1. En la vista, cada alumno tiene una opción «Borrar» que envía su `id` al controlador.
2. El controlador `borrar.php` recibe el `id`.
3. Incluye el modelo.
4. Recupera el alumno por su identificador o crea el objeto con ese identificador, según los métodos que hayas diseñado.
5. Llama a `delete()`.
6. Redirige al controlador principal.
7. El controlador principal vuelve a consultar el listado y carga la vista.

Así puedes explicar qué hace cada archivo y dónde debe ir el código.

## 2.7. Cómo plantearlo en el examen

Antes de escribir PHP, dibuja tres columnas: Modelo, Controlador y Vista. Clasifica cada tarea:

- SQL y conexión → Modelo.
- Recoger GET/POST y decidir qué acción ejecutar → Controlador.
- HTML y formularios → Vista.

Después desarrolla primero el listado, luego el alta y, por último, modificación y borrado. Comprueba que todos los enlaces y formularios apuntan a archivos de `Controller`.

### Errores típicos en MVC

- Poner SQL en la vista.
- Poner todo el HTML dentro del modelo.
- Enlazar directamente una vista desde otra vista.
- Olvidar incluir la clase del modelo en el controlador.
- No pasar los datos a la vista mediante `$data`.
- Confundir `->` (método de objeto) con `::` (método estático).
- Hacer `header()` después de imprimir contenido.

---

# 3. Clase Alumno y almacenamiento JSON (sin base de datos)

Este apartado es distinto de los anteriores: **no se conecta a MySQL y no se utiliza PDO**. Los datos se guardan en un fichero, por ejemplo `alumnos.json`.

El PDF explica POO en el tema 9 (páginas 112–114), manejo de ficheros en el tema 8 y la estructura JSON en el tema 12 (páginas 140–141). El uso de `PUT` y `DELETE` que aparece en tu resumen debes aplicarlo según el formato de petición que pida el profesor.

## 3.1. Crear la clase Alumno

La clase representa un alumno y tendrá los atributos:

- `nombre`
- `nota`
- `modulo`
- `grupo`

Pasos:

1. Crear `Alumno.php`.
2. Declarar la clase.
3. Declarar los atributos, preferiblemente privados.
4. Crear el constructor que reciba los cuatro datos.
5. Crear getters y setters.
6. Añadir los métodos que pida el ejercicio para consultar, insertar, actualizar o seleccionar alumnos.

Recuerda la sintaxis de POO:

- `$this->atributo`: atributo del objeto actual.
- `public function __construct(...)`: constructor.
- `getNombre()` / `setNombre(...)`: métodos de acceso.
- `include_once 'Alumno.php'`: incluir la clase donde se vaya a utilizar.

Como no hay base de datos, los métodos de persistencia deben trabajar con el fichero JSON, no ejecutar SQL. Puedes separar las operaciones de fichero en otra clase o implementarlas en los métodos que te soliciten.

## 3.2. Formulario HTML

Crea un formulario con:

- Un `input` de texto llamado `nombre`.
- Un `input` numérico llamado `nota`.
- Un `select` llamado `modulo`.
- Un `select` llamado `grupo`.

Los `name` deben coincidir con las claves que leerá el PHP. El formulario del enunciado utiliza POST.

En el archivo que recibe los datos, el resumen indica que se utilice `$_REQUEST`. Por tanto, debes saber recuperar cada clave y comprobar que existe antes de procesarla.

## 3.3. Pasar los datos a PHP y crear el alumno

Hay dos enfoques posibles, tal como recoge tu resumen:

**Enfoque A: array asociativo.** Recoger los cuatro campos y guardarlos en un array cuyas claves sean `nombre`, `nota`, `modulo` y `grupo`.

**Enfoque B: objeto.** Incluir `Alumno.php`, recoger los cuatro campos y crear una instancia de `Alumno` con ellos.

Si el enunciado dice expresamente «utiliza la clase Alumno», usa el segundo enfoque. Si solo pide guardar el contenido del formulario en JSON, el primero puede ser suficiente.

## 3.4. Qué aspecto tiene JSON

JSON es texto estructurado. Un objeto utiliza llaves `{}` y pares clave/valor; una lista de objetos utiliza corchetes `[]`.

La idea para varios alumnos es guardar una lista, no sobrescribir el fichero con un único alumno cada vez. Conceptualmente:

```json
[
  {
    "nombre": "Alumno 1",
    "nota": 7,
    "modulo": "PHP",
    "grupo": "A"
  },
  {
    "nombre": "Alumno 2",
    "nota": 8,
    "modulo": "Java",
    "grupo": "B"
  }
]
```

No tienes que copiar estos datos: sirven para reconocer la estructura. Cada alumno es un objeto JSON y todos están dentro de un array.

## 3.5. Guardar y leer el fichero

Funciones que debes conocer:

| Función | Para qué sirve |
|---|---|
| `fopen($archivo, "r")` | Abrir para lectura |
| `fopen($archivo, "w")` | Abrir para escritura; reemplaza el contenido |
| `fopen($archivo, "a")` | Abrir para añadir al final |
| `fread()` | Leer bytes del fichero |
| `fwrite()` | Escribir en el fichero |
| `fclose()` | Cerrar el fichero |
| `file_get_contents()` | Leer el fichero completo como texto |
| `file_put_contents()` | Escribir texto en el fichero |
| `json_encode()` | Convertir un valor PHP a texto JSON |
| `json_decode()` | Convertir texto JSON a un valor PHP |

Procedimiento de guardado:

1. Leer el contenido que ya existe, si lo hay.
2. Decodificarlo a un array PHP.
3. Añadir el nuevo alumno al array.
4. Codificar el array completo con `json_encode()`.
5. Guardar el resultado en el fichero.

Procedimiento de lectura:

1. Leer el texto con `file_get_contents()`.
2. Decodificarlo con `json_decode()`.
3. Recorrer los alumnos con `foreach`.
4. Mostrar sus propiedades o claves.

**Atención:** abrir directamente en modo `"w"` borra el contenido anterior. Si quieres conservar varios alumnos, primero debes leer los datos existentes y volver a guardar la colección completa.

Decide si vas a decodificar como objeto o como array:

- `json_decode($json)`: devuelve objetos (`$alumno->nombre`).
- `json_decode($json, true)`: devuelve arrays asociativos (`$alumno["nombre"]`).

Sé coherente: utiliza la forma de acceso que corresponda a la opción elegida.

## 3.6. INSERT, PUT y DELETE en este ejercicio

En este apartado las operaciones se hacen sobre el fichero JSON:

- **Insertar:** leer la lista, añadir el alumno, codificar y guardar.
- **PUT / actualizar:** leer la lista, localizar el alumno que se quiere cambiar, modificar sus datos y guardar de nuevo toda la lista.
- **DELETE / borrar:** leer la lista, localizar el alumno y quitarlo de la colección; guardar el resultado actualizado.

Para actualizar o borrar necesitas una forma de identificar inequívocamente al alumno. El resumen de atributos no incluye un `id`; si el profesor no proporciona uno, pregunta qué criterio se utilizará (por ejemplo, nombre o posición). No supongas que el nombre es único.

### Importante: formularios HTML y PUT/DELETE

Un formulario HTML normal admite directamente `GET` y `POST`, no `PUT` ni `DELETE`. Si el ejercicio exige esos métodos HTTP reales, la petición debe enviarse con una herramienta que permita especificar el método (por ejemplo, `fetch` desde JavaScript o un cliente HTTP). Si en clase el profesor ha indicado simularlos mediante un campo oculto o una variable de acción dentro de POST, sigue exactamente ese método de clase.

En PHP, el método HTTP real de la petición se consulta con:

```php
$_SERVER["REQUEST_METHOD"]
```

No confundas el nombre de una operación CRUD con el método HTTP que realmente ha enviado el navegador.

## 3.7. Secuencia mental para modificar un alumno

Memoriza este orden porque es fácil que aparezca en el examen:

1. Leer `alumnos.json`.
2. Convertir el JSON a array u objetos PHP.
3. Recorrer la colección y localizar el alumno.
4. Cambiar los atributos necesarios.
5. Convertir toda la colección de nuevo a JSON.
6. Guardar el contenido actualizado.
7. Cerrar el fichero si utilizaste `fopen()`.

Para borrar, el proceso es igual, pero en el paso 4 eliminas el elemento de la colección en lugar de cambiar sus atributos.

### Errores típicos en JSON

- Sobrescribir el fichero y perder los alumnos anteriores.
- Olvidar `json_decode()` antes de recorrer o modificar.
- Olvidar `json_encode()` antes de guardar.
- Mezclar acceso como objeto (`->`) y como array (`[]`).
- No comprobar si el fichero existe o está vacío.
- No decidir cómo identificar al alumno que se modifica o elimina.
- Intentar enviar PUT/DELETE con un formulario HTML convencional sin mecanismo adicional.

---

# 4. Qué debes practicar para llegar preparado

Utiliza esta lista como comprobación. No marques un apartado hasta que seas capaz de explicarlo y escribirlo sin mirar.

## Bloque 1: PDO y CRUD

- [ ] Incluir una conexión PDO existente.
- [ ] Explicar `try`, `catch` y `PDOException`.
- [ ] Hacer un `SELECT` y recuperar todas las filas.
- [ ] Mostrar filas con `foreach` en una tabla HTML.
- [ ] Crear un formulario POST y recoger sus campos.
- [ ] Insertar un registro.
- [ ] Recuperar un registro por `id`.
- [ ] Actualizar un registro con `UPDATE` y `WHERE`.
- [ ] Borrar un registro con `DELETE` y `WHERE`.
- [ ] Recoger un identificador mediante GET.
- [ ] Hacer una paginación con `LIMIT` y `OFFSET`.
- [ ] Calcular correctamente el desplazamiento de las páginas.

## Bloque 2: MVC

- [ ] Explicar qué responsabilidad tiene Modelo, Vista y Controlador.
- [ ] Dibujar la estructura de carpetas.
- [ ] Crear una clase de conexión con `connectDB()`.
- [ ] Crear una clase Alumno con atributos privados y constructor.
- [ ] Diferenciar métodos de instancia y estáticos.
- [ ] Preparar métodos CRUD en el modelo.
- [ ] Hacer que el controlador prepare `$data`.
- [ ] Incluir la vista desde el controlador.
- [ ] Hacer el recorrido completo de un borrado y su redirección.

## Bloque 3: JSON

- [ ] Crear la clase Alumno y sus getters/setters.
- [ ] Crear un formulario con input y select.
- [ ] Recoger los datos con `$_REQUEST` si así lo exige el enunciado.
- [ ] Crear un array de alumnos y no solo un registro.
- [ ] Convertir PHP a JSON con `json_encode()`.
- [ ] Leer el fichero y decodificar con `json_decode()`.
- [ ] Recorrer los datos con `foreach`.
- [ ] Insertar sin perder los registros anteriores.
- [ ] Localizar y modificar un alumno.
- [ ] Eliminar un alumno y guardar la colección.
- [ ] Diferenciar POST de los métodos HTTP PUT y DELETE.

---

# 5. Referencias rápidas del PDF

| Materia | Apartado / páginas del PDF |
|---|---|
| Formularios y GET/POST | Tema 3, desde página 23 aprox. |
| Arrays y `foreach` | Tema 5, páginas 31–45 aprox. |
| Ficheros | Tema 8, páginas 73–81 |
| Clases, objetos, getters/setters, herencia y abstractas | Tema 9, páginas 112–114 |
| PDO, SELECT, INSERT, CRUD y paginación | Tema 10, páginas 115–121 |
| Modelo, Vista, Controlador | Tema 11, páginas 124–134 |
| JSON y estructura de datos | Tema 12, páginas 140–141 |

Las páginas indicadas son las páginas impresas del documento; el número que muestra el visor PDF puede variar por la portada y el índice.

---

# 6. Consejos para el examen

1. **Lee primero el esquema de la tabla o el formato del JSON.** No inventes nombres de campos.
2. **Identifica dónde se recibe cada dato.** POST, GET o `$_REQUEST`, según el enunciado.
3. **Separa los pasos.** Recibir datos, procesarlos, persistirlos y mostrar/ redirigir.
4. **Prueba primero el listado.** Te confirma que la conexión o la lectura JSON funcionan.
5. **Haz una operación cada vez.** Inserta y comprueba; después modifica; después borra.
6. **Comprueba rutas y nombres.** En el ZIP la conexión se llama `conexion.php` y la variable es `$CONEXION`.
7. **No mezcles los tres bloques.** El CRUD y MVC del resumen utilizan base de datos; el ejercicio JSON no.
8. **No memorices un programa entero.** Memoriza el flujo de cada operación y la función de cada archivo.

**Idea clave:** en el primer bloque PHP habla directamente con la base de datos; en MVC el Modelo habla con la base de datos y el Controlador coordina Modelo y Vista; en el tercer bloque PHP lee y escribe un fichero JSON en lugar de utilizar MySQL.
