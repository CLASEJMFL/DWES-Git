# Resumen – Desarrollo Web en Entorno Servidor (PHP)
## Temas 10, 11 y 12

---

# TEMA 10. Acceso a bases de datos

## 1. Acceso a bases de datos desde PHP

PHP permite conectarse a una base de datos y ejecutar instrucciones SQL para:

- Consultar registros (`SELECT`).
- Insertar registros (`INSERT`).
- Modificar registros (`UPDATE`).
- Eliminar registros (`DELETE`).
- Crear tablas y gestionar bases de datos.

Existen tres formas principales de acceder a bases de datos desde PHP:

| Sistema | Características |
|---|---|
| `mysql` | Antiguo y obsoleto. No se recomienda. |
| `mysqli` | Versión mejorada de MySQL. |
| `PDO` | Permite trabajar con diferentes gestores de bases de datos. |

**Importante: PDO es el sistema que utiliza el temario.**

## 2. PDO (PHP Data Objects)

PDO es una interfaz que permite conectar PHP con diferentes sistemas gestores de bases de datos.

Su principal ventaja es que permite cambiar de gestor de bases de datos sin tener que modificar toda la aplicación.

### Establecer una conexión

```php
<?php
try {
    $conexion = new PDO(
        "mysql:host=localhost;dbname=banco;charset=utf8",
        "root",
        "root"
    );

    echo "Conexión establecida";

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
```

**Partes importantes:**

- `new PDO()`: crea la conexión.
- `mysql`: gestor de base de datos.
- `host=localhost`: servidor donde está MySQL.
- `dbname=banco`: nombre de la base de datos.
- `root`: usuario.
- `root`: contraseña.
- `try`: intenta ejecutar el código.
- `catch`: captura los errores de conexión.
- `PDOException`: tipo de excepción de PDO.

## 3. Operaciones sobre una tabla

Las operaciones principales son las cuatro acciones CRUD:

### CREATE – INSERT (Insertar)

Añade un registro a una tabla.

```sql
INSERT INTO cliente (dni, nombre)
VALUES ('12345678A', 'Juan');
```

### READ – SELECT (Consultar)

Recupera información de una tabla.

```sql
SELECT * FROM cliente;
```

### UPDATE (Modificar)

Modifica los datos de un registro.

```sql
UPDATE cliente
SET nombre = 'Pedro'
WHERE dni = '12345678A';
```

### DELETE (Eliminar)

Elimina un registro.

```sql
DELETE FROM cliente
WHERE dni = '12345678A';
```

### Métodos PDO importantes

- `query()`: ejecuta consultas SQL, normalmente de selección (`SELECT`).
- `exec()`: ejecuta instrucciones que modifican datos, como `INSERT`, `UPDATE` y `DELETE`.
- `rowCount()`: devuelve el número de filas afectadas o encontradas, según la operación y el controlador.
- `$conexion = null`: cierra la conexión.

Ejemplo:

```php
$consulta = $conexion->query("SELECT * FROM cliente");

while ($fila = $consulta->fetch()) {
    echo $fila['nombre'] . "<br>";
}
```

`fetch()` permite recuperar los registros de uno en uno.

**Idea importante:** antes de insertar un cliente, el temario comprueba que no exista otro con el mismo DNI.

## 4. Error al iniciar MySQL en XAMPP

El tema explica cómo solucionar un posible problema de corrupción de la base de datos.

Pasos indicados:

1. Entrar en `C:\xampp\mysql`.
2. Cambiar el nombre de la carpeta `data` por `data_old`.
3. Crear una carpeta nueva llamada `data`.
4. Copiar el contenido de `backup` dentro de la nueva carpeta `data`.

**Importante:** realizar una copia de seguridad antes de manipular los datos.

---

# TEMA 11. Modelo Vista Controlador (MVC)

## 1. ¿Qué es MVC?

MVC significa **Modelo-Vista-Controlador**.

Es un patrón de arquitectura que permite organizar el código de una aplicación web separando sus responsabilidades en tres partes.

Su objetivo es:

- Organizar mejor el código.
- Facilitar el mantenimiento.
- Evitar mezclar HTML, lógica y acceso a bases de datos.
- Reutilizar código.
- Facilitar futuras modificaciones.

## 2. Las tres partes de MVC

### A) El modelo (Model)

Es la parte encargada de gestionar los datos de la aplicación y comunicarse con la base de datos.

Se almacena en la carpeta `Model`.

Sus funciones son:

- Conectarse a la base de datos.
- Consultar información.
- Insertar registros.
- Modificar registros.
- Eliminar registros.

En el temario se establece:

1. Una clase con el nombre de la base de datos, que proporciona la conexión mediante un método estático `connectDB()`.
2. Una clase por cada tabla de la base de datos.

Ejemplo: si tenemos una tabla `producto`, creamos una clase `Producto`.

Sus métodos habituales son:

| Método | Función |
|---|---|
| `insert()` | Inserta un objeto en la BD. |
| `delete()` | Elimina un registro. |
| `update()` | Actualiza un registro. |
| `getElementos()` | Devuelve todos los registros en un array de objetos. |
| `getElementoById($id)` | Devuelve un objeto por su identificador. |

### B) La vista (View)

Es la parte encargada de mostrar la información al usuario.

Se almacena en la carpeta `View`.

Sus funciones son:

- Generar el HTML de la página.
- Mostrar los datos que recibe del controlador.
- Mostrar formularios, tablas, imágenes, etc.
- Presentar la información de forma visual.

**Importante:**

- La vista no debe encargarse de consultar la base de datos.
- Los datos que necesita se reciben mediante el array asociativo `$data[]`.
- Las vistas no se enlazan directamente: se incluyen desde los controladores.
- Los enlaces `href` y los formularios `action` apuntan a los controladores.

Ejemplo:

```php
<h1>Listado de productos</h1>

<?php
foreach ($data['productos'] as $producto) {
    echo $producto->getNombre();
}
?>
```

### C) El controlador (Controller)

Es el encargado de coordinar toda la aplicación.

Se almacena en la carpeta `Controller`.

Sus funciones son:

- Recibir las peticiones del usuario.
- Recoger los datos de formularios.
- Llamar a los métodos del modelo.
- Gestionar la lógica de negocio.
- Preparar los datos para las vistas.
- Cargar la vista correspondiente.
- Gestionar sesiones, cookies y operaciones necesarias.

Ejemplo:

```php
<?php
require_once '../Model/Producto.php';

// Obtener productos
$data['productos'] = Producto::getElementos();

// Cargar la vista
include '../View/index_view.php';
?>
```

## 3. Cómo funciona MVC en la práctica

Imagina una tienda online en la que queremos mostrar todos los productos.

1. **El usuario solicita la página:** accede al controlador `index.php`.
2. **El controlador llama al modelo:** ejecuta `Producto::getElementos()`.
3. **El modelo consulta la base de datos:** recupera los productos y devuelve un array de objetos.
4. **El controlador prepara los datos:** los almacena en `$data['productos']`.
5. **Se carga la vista:** incluye `index_view.php`.
6. **El usuario ve los productos:** la vista genera el HTML y muestra el listado.

## 4. Estructura de carpetas de un proyecto MVC

Una aplicación siguiendo este patrón podría tener esta estructura:

```text
Tienda/
│
├── Model/
│   ├── TiendaDB.php
│   └── Producto.php
│
├── View/
│   ├── index_view.php
│   ├── alta_view.php
│   ├── estilos.css
│   └── images/
│
├── Controller/
│   ├── index.php
│   ├── alta.php
│   ├── graba.php
│   ├── actualiza.php
│   └── borra.php
│
└── index.php
```

El `index.php` de la raíz suele encargarse únicamente de redirigir al controlador principal.

### Para memorizar

- **Modelo =** datos y base de datos.
- **Vista =** HTML e interfaz.
- **Controlador =** lógica y coordinación.

---

# TEMA 12. Servicios web (Web Services)

## 1. ¿Qué son los servicios web?

Un servicio web es un mecanismo que permite que dos aplicaciones se comuniquen entre sí e intercambien información a través de Internet.

Hay dos partes:

- **Proveedor:** aplicación que ofrece los datos o servicios.
- **Consumidor:** aplicación que solicita y utiliza esos datos.

Ejemplo: una aplicación meteorológica quiere mostrar la temperatura de Sevilla. En lugar de obtener los datos por sí misma, solicita la información a un servicio web como OpenWeatherMap.

Existen dos formas habituales de implementar servicios web:

| SOAP | REST |
|---|---|
| Utiliza XML. | Puede utilizar JSON o XML. |
| Tiene una estructura más estricta. | Es más sencillo y flexible. |
| Utiliza mensajes SOAP. | Utiliza peticiones HTTP. |
| Frecuente en servicios financieros y pagos. | Muy utilizado en aplicaciones web y móviles. |

**Importante: el tema se centra principalmente en REST.**

## 2. Consumo de servicios REST

Consumir un servicio web significa utilizar un servicio que ofrece otra aplicación.

Para ello necesitamos conocer su URL y consultar su documentación.

El funcionamiento es:

1. Nuestra aplicación realiza una petición HTTP.
2. El servidor recibe la petición.
3. El servidor procesa la solicitud.
4. Devuelve los datos, normalmente en JSON.
5. PHP interpreta esos datos y los utiliza.

### Formas de realizar peticiones

El temario explica dos alternativas:

**A) cURL**

Es una librería que permite realizar peticiones a servidores remotos.

**B) file_get_contents()**

Es la alternativa utilizada en los ejemplos del tema.

Permite leer el contenido de una URL y devolverlo como una cadena de texto.

```php
$datos = file_get_contents(
    "http://miescuela.com/alumnos"
);
```

### Ejemplo: consultar el tiempo con OpenWeatherMap

El tema utiliza el servicio OpenWeatherMap para obtener información meteorológica.

```php
<?php

$datos = file_get_contents(
    "http://api.openweathermap.org/data/2.5/weather?q=Sevilla,Spain&units=metric&appid=MI_API_KEY"
);

$tiempo = json_decode($datos);

echo "Temperatura: " . $tiempo->main->temp . "ºC";
echo "<br>";

echo "Humedad: " . $tiempo->main->humidity . "%";
echo "<br>";

echo "Presión: " . $tiempo->main->pressure . "mb";

?>
```

**¿Qué hace cada función?**

- `file_get_contents()`: realiza la petición y recoge la respuesta.
- `$datos`: almacena la respuesta original en formato JSON.
- `json_decode()`: transforma el JSON en un objeto PHP.
- `$tiempo->main->temp`: accede a la temperatura.
- `$tiempo->main->humidity`: accede a la humedad.
- `$tiempo->main->pressure`: accede a la presión.

### API Key

Una API Key es una clave que identifica al usuario que utiliza un servicio web.

Se utiliza para:

- Identificar quién realiza las peticiones.
- Controlar el número de consultas.
- Establecer límites de uso.
- Gestionar el acceso al servicio.

En el ejemplo de OpenWeatherMap es necesario registrarse y obtener una clave.

## 3. Estructura de JSON

JSON significa *JavaScript Object Notation*.

Es un formato ligero de intercambio de información que permite enviar y recibir datos entre aplicaciones.

Es independiente del lenguaje de programación.

JSON tiene dos estructuras principales:

### A) Objetos

Se representan mediante llaves `{ }`.

Contienen pares de nombre y valor.

```json
{
    "nombre": "Juan",
    "edad": 25,
    "ciudad": "Sevilla"
}
```

Cada elemento tiene:

- Nombre o clave.
- Dos puntos.
- Valor.

Los elementos se separan mediante comas.

### B) Arrays

Se representan mediante corchetes `[ ]`.

Contienen una lista ordenada de valores.

```json
[
    "PHP",
    "Java",
    "Python"
]
```

### Valores que puede contener JSON

- Cadenas de texto.
- Números.
- `true`.
- `false`.
- `null`.
- Objetos.
- Arrays.

También se pueden anidar unas estructuras dentro de otras.

### Convertir JSON en PHP y viceversa

Estas dos funciones son fundamentales:

#### json_decode()

**JSON → PHP**

Convierte una cadena JSON en un objeto PHP o en un array asociativo si se indica `true` como segundo parámetro.

```php
$objeto = json_decode($datos);
```

#### json_encode()

**PHP → JSON**

Convierte un array u objeto PHP en una cadena JSON.

```php
$json = json_encode($datos);
```

Ejemplo:

```php
$datos = '{"nombre":"Juan","edad":25}';

$persona = json_decode($datos);

echo $persona->nombre;
```

Resultado: `Juan`.

## 4. Cabeceras o Headers HTTP

Las cabeceras HTTP contienen información necesaria para la comunicación entre cliente y servidor.

Se utilizan para indicar:

- El tipo de contenido.
- El navegador que realiza la petición.
- La dirección solicitada.
- El método HTTP utilizado.
- Información de autenticación.
- El código de respuesta.

Existen dos tipos:

### A) Cabeceras de petición (Request)

Son las que envía el cliente al servidor.

Ejemplo:

```text
GET /index.php HTTP/1.1
Host: ejemplo.com
User-Agent: Firefox
Accept: text/html
```

La primera línea contiene tres elementos:

1. Método HTTP: `GET`.
2. Ruta: `/index.php`.
3. Protocolo: `HTTP/1.1`.

En PHP podemos consultar información de la petición mediante:

```php
$_SERVER
```

Es un array asociativo que contiene información de la petición y del servidor.

### B) Cabeceras de respuesta (Response)

Son las que envía el servidor al cliente.

Contienen:

- Código de estado.
- Mensaje de estado.
- Información adicional.
- Tipo de contenido que se devuelve.

Ejemplo:

```text
HTTP/1.1 200 OK
Content-Type: application/json
```

El código `200` indica que la petición se ha realizado correctamente.

En PHP, el cliente puede consultar las cabeceras de respuesta mediante:

```php
$http_response_header
```

### Códigos HTTP importantes

| Código | Significado |
|---|---|
| 200 | Correcto. |
| 400 | Solicitud incorrecta. |
| 401 | No autorizado. |
| 403 | Prohibido. |
| 404 | Recurso no encontrado. |

### C) Crear cabeceras desde PHP

Se utiliza la función `header()`.

```php
header("Content-Type: application/json;charset=utf-8");
```

Indica que la respuesta del servidor contiene información JSON codificada en UTF-8.

### stream_context_create()

Esta función permite crear un contexto para configurar las cabeceras de una petición.

Por ejemplo, podemos indicar el método HTTP y un token de autenticación.

```php
$array_datos = [
    'http' => [
        'method' => 'GET',
        'header' => 'X-Auth-Token: MI_TOKEN'
    ]
];

$contexto = stream_context_create($array_datos);

$respuesta = file_get_contents(
    "http://servidor.com",
    false,
    $contexto
);
```

El segundo parámetro `false` indica que no se especifica una ruta concreta donde buscar el recurso.

## 5. Creación de servicios web

En este apartado aprendemos a crear nuestro propio servicio web utilizando PHP.

La diferencia es:

- **Consumir un servicio:** solicitar información a otro servidor.
- **Crear un servicio:** ofrecer información a otros servidores.

Un servicio REST puede utilizar cuatro métodos HTTP principales:

| Método | Operación | Función |
|---|---|---|
| GET | Consultar | Obtiene información de la base de datos. |
| POST | Insertar | Añade información nueva. |
| PUT | Modificar | Actualiza información existente. |
| DELETE | Eliminar | Elimina información. |

### Obtener el método de la petición

Para saber qué método HTTP ha utilizado el cliente:

```php
$metodo = $_SERVER['REQUEST_METHOD'];
```

### Recoger los parámetros

Para GET y POST podemos utilizar:

```php
$_REQUEST
```

Sin embargo, para PUT y DELETE el temario utiliza:

```php
parse_str(
    file_get_contents("php://input"),
    $parametros
);
```

Esto permite recoger los parámetros enviados en el cuerpo de la petición y almacenarlos en un array asociativo.

### Enviar la respuesta JSON

Una vez procesada la petición, el servidor devuelve los datos utilizando:

```php
echo json_encode($respuesta);
```

### Enviar el código de estado

El temario utiliza una función para generar las cabeceras:

```php
function setCabecera($codEstado, $mensaje) {

    header("HTTP/1.1 $codEstado $mensaje");

    header("Content-Type: application/json;charset=utf-8");
}
```

Esta función indica el código de respuesta y que el contenido devuelto está en formato JSON.

### Ejemplo de funcionamiento

Imagina que tenemos una API REST para gestionar productos de una tienda:

| Método | Operación |
|---|---|
| GET | Consultar productos por nombre o precio. |
| POST | Insertar un producto. |
| PUT | Añadir stock a un producto. |
| DELETE | Eliminar un producto. |

Si intentamos eliminar un producto que no existe, el servidor devolverá un código `404` y un mensaje indicando que no se ha encontrado.

### Postman

Postman es un programa que permite realizar peticiones a servicios web y visualizar sus respuestas sin necesidad de crear una aplicación cliente.

Permite configurar:

- URL.
- Método HTTP.
- Parámetros.
- Cabeceras.
- Datos enviados.
- Respuesta del servidor.

Es especialmente útil para probar los métodos GET, POST, PUT y DELETE.

---

# REPASO FINAL PARA EL EXAMEN

Estos son los conceptos que debes dominar de los tres temas.

| Concepto | Qué debes recordar |
|---|---|
| PDO | Conectar PHP con bases de datos. |
| `new PDO()` | Crear una conexión. |
| `query()` | Ejecutar consultas SQL. |
| `exec()` | Ejecutar inserciones, modificaciones y borrados. |
| `fetch()` | Recuperar registros. |
| MVC | Modelo, Vista y Controlador. |
| Model | Gestiona los datos y la BD. |
| View | Genera la interfaz HTML. |
| Controller | Coordina la aplicación y su lógica. |
| JSON | Formato de intercambio de datos. |
| `json_decode()` | JSON a PHP. |
| `json_encode()` | PHP a JSON. |
| REST | Comunicación entre aplicaciones mediante HTTP. |
| API Key | Clave de identificación para utilizar una API. |
| Headers | Información adicional de las peticiones y respuestas HTTP. |
| GET | Consultar. |
| POST | Insertar. |
| PUT | Modificar. |
| DELETE | Eliminar. |
| `$_SERVER` | Consultar información de la petición. |
| `$_REQUEST` | Recoger parámetros GET y POST. |
| `php://input` | Leer el cuerpo de la petición. |
| `header()` | Enviar cabeceras HTTP. |
| Postman | Probar servicios web. |

## Lo que más debes memorizar

### Tema 10
- Diferencias entre mysql, mysqli y PDO.
- Cómo establecer una conexión PDO.
- Diferencia entre `query()` y `exec()`.
- Operaciones CRUD.

### Tema 11
- Qué significa MVC.
- Funciones del Modelo, Vista y Controlador.
- Estructura de carpetas.
- Cómo se pasan los datos mediante `$data[]`.

### Tema 12
- Diferencias entre SOAP y REST.
- Consumir una API con `file_get_contents()`.
- Diferencias entre `json_decode()` y `json_encode()`.
- Métodos GET, POST, PUT y DELETE.
- Cabeceras HTTP y códigos de estado.
- Cómo crear un servicio web en PHP.

