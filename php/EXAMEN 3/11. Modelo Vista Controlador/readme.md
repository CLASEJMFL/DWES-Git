# UNIDAD 11 – MODELO VISTA CONTROLADOR (MVC)

## 1. ¿Qué es MVC?

MVC (Model View Controller) es un patrón de diseño que divide una aplicación en tres partes para organizar el código.

| Componente | Función |
|---|---|
| Modelo (Model) | Gestiona los datos y la base de datos. |
| Vista (View) | Muestra la información al usuario. |
| Controlador (Controller) | Contiene la lógica y comunica el modelo con la vista. |

Ejemplo: en una aplicación de una pizzería:
- El modelo obtiene las ofertas de MySQL.
- El controlador pide las ofertas al modelo.
- La vista recibe las ofertas y las muestra.

## 2. Estructura de carpetas

```text
Proyecto/
├── Controller/
│   ├── index.php
│   ├── nuevaOferta.php
│   ├── grabaOferta.php
│   ├── actualizaOferta.php
│   ├── updateOferta.php
│   └── borraOferta.php
├── Model/
│   ├── Oferta.php
│   └── PizzeriaDB.php
├── View/
│   ├── index_view.php
│   ├── nuevaOferta_view.php
│   ├── actualizaOferta_view.php
│   └── images/
└── index.php
```

- **Model:** clases PHP y operaciones con la base de datos.
- **View:** HTML, CSS, JavaScript e imágenes.
- **Controller:** recibe peticiones y coordina la aplicación.

## 3. EL MODELO (MODEL)

El modelo gestiona los datos y se comunica con la base de datos.

### 3.1. Clase de conexión

Archivo: `PizzeriaDB.php`.

```php
<?php

abstract class PizzeriaDB {

    private static $server = 'localhost';
    private static $db = 'pizzeria';
    private static $user = 'root';
    private static $password = '';

    public static function connectDB() {

        try {
            $connection = new PDO(
                "mysql:host=".self::$server.
                ";dbname=".self::$db.
                ";charset=utf8",
                self::$user,
                self::$password
            );

        } catch (PDOException $e) {
            echo "Error de conexión";
            die("Error: " . $e->getMessage());
        }

        return $connection;
    }
}
?>
```

**Conceptos importantes:**
- `PDO`: permite conectarse a la base de datos.
- `try`: intenta ejecutar una operación.
- `catch`: captura errores.
- `return`: devuelve la conexión.
- `static`: permite llamar al método sin crear un objeto.

Uso:

```php
$conexion = PizzeriaDB::connectDB();
```

### 3.2. Crear una clase por cada tabla

Ejemplo: tabla `oferta`.

| Campo | Tipo |
|---|---|
| id | Autonumérico |
| titulo | Texto |
| imagen | Texto |
| descripcion | Texto |

Archivo: `Oferta.php`.

**Paso 1. Incluir la conexión:**

```php
require_once 'PizzeriaDB.php';
```

**Paso 2. Crear la clase y los atributos:**

```php
class Oferta {

    private $id;
    private $titulo;
    private $imagen;
    private $descripcion;

}
```

**Paso 3. Crear el constructor:**

```php
function __construct(
    $id=0,
    $titulo="",
    $imagen="",
    $descripcion=""
) {
    $this->id = $id;
    $this->titulo = $titulo;
    $this->imagen = $imagen;
    $this->descripcion = $descripcion;
}
```

El constructor inicializa los atributos. `$this` hace referencia al objeto actual.

Ejemplo de creación:

```php
$oferta = new Oferta(
    1,
    "Pizza familiar",
    "pizza.jpg",
    "Pizza para cuatro personas"
);
```

**Paso 4. Crear los getters:**

```php
public function getId() {
    return $this->id;
}

public function getTitulo() {
    return $this->titulo;
}

public function getImagen() {
    return $this->imagen;
}

public function getDescripcion() {
    return $this->descripcion;
}
```

Los getters permiten obtener los valores de los atributos privados.

### 3.3. Métodos CRUD

CRUD significa:
- Create: crear.
- Read: consultar.
- Update: modificar.
- Delete: eliminar.

#### A) Insertar: insert()

```php
public function insert() {

    $conexion = PizzeriaDB::connectDB();

    $insercion = "INSERT INTO oferta
    (titulo, imagen, descripcion)
    VALUES (
        '$this->titulo',
        '$this->imagen',
        '$this->descripcion'
    )";

    $conexion->exec($insercion);

    $conexion = null;
}
```

Pasos:
1. Conectarse.
2. Crear la consulta INSERT.
3. Ejecutarla con `exec()`.
4. Cerrar la conexión.

No se introduce el id porque es autonumérico.

#### B) Eliminar: delete()

```php
public function delete() {

    $conexion = PizzeriaDB::connectDB();

    $borrado = "DELETE FROM oferta
    WHERE id='$this->id'";

    $conexion->exec($borrado);

    $conexion = null;
}
```

Pasos:
1. Conectarse.
2. Crear la consulta DELETE.
3. Indicar con WHERE el registro.
4. Ejecutar con exec().
5. Cerrar la conexión.

#### C) Modificar: update()

```php
public function update() {

    $conexion = PizzeriaDB::connectDB();

    $actualiza = "UPDATE oferta
    SET titulo='$this->titulo',
        imagen='$this->imagen',
        descripcion='$this->descripcion'
    WHERE id='$this->id'";

    $conexion->exec($actualiza);

    $conexion = null;
}
```

Pasos:
1. Conectarse.
2. Crear la consulta UPDATE.
3. Indicar los campos con SET.
4. Identificar el registro mediante WHERE.
5. Ejecutar con exec().
6. Cerrar la conexión.

#### D) Consultar todos: getOfertas()

```php
public static function getOfertas() {

    $conexion = PizzeriaDB::connectDB();

    $seleccion = "SELECT id, titulo, imagen, descripcion
    FROM oferta";

    $consulta = $conexion->query($seleccion);

    $ofertas = [];

    while ($registro = $consulta->fetchObject()) {

        $ofertas[] = new Oferta(
            $registro->id,
            $registro->titulo,
            $registro->imagen,
            $registro->descripcion
        );
    }

    $conexion = null;

    return $ofertas;
}
```

Pasos:
1. Conectarse.
2. Crear un SELECT.
3. Ejecutarlo con query().
4. Crear un array vacío.
5. Recorrer los resultados con while.
6. Crear un objeto por cada registro.
7. Guardar los objetos en el array.
8. Devolver el array.

#### E) Consultar por ID: getOfertaById($id)

```php
public static function getOfertaById($id) {

    $conexion = PizzeriaDB::connectDB();

    $seleccion = "SELECT id, titulo, imagen, descripcion
    FROM oferta WHERE id=$id";

    $consulta = $conexion->query($seleccion);

    if ($consulta->rowCount() > 0) {

        $registro = $consulta->fetchObject();

        $oferta = new Oferta(
            $registro->id,
            $registro->titulo,
            $registro->imagen,
            $registro->descripcion
        );

        $conexion = null;

        return $oferta;

    } else {

        $conexion = null;

        return false;
    }
}
```

Pasos:
1. Recibir el ID.
2. Conectarse.
3. Buscar mediante SELECT y WHERE.
4. Comprobar si existe.
5. Si existe, crear y devolver el objeto.
6. Si no existe, devolver false.

**Diferencias:**

| Método | Resultado |
|---|---|
| insert() | Inserta un registro. |
| delete() | Elimina un registro. |
| update() | Modifica un registro. |
| getOfertas() | Devuelve un array de objetos. |
| getOfertaById($id) | Devuelve un objeto o false. |

Los métodos estáticos se llaman así:

```php
Oferta::getOfertas();
Oferta::getOfertaById(3);
```

## 4. LA VISTA (VIEW)

La vista muestra los datos al usuario.

Contiene HTML, CSS, JavaScript e imágenes.

No debe realizar consultas SQL ni conectarse directamente a la base de datos.

### 4.1. Recibir datos

El controlador envía información mediante un array llamado `$data`.

Controlador:

```php
$data['usuario'] = "Juan";
```

Vista:

```php
<h2>Usuario: <?= $data['usuario'] ?></h2>
```

### 4.2. Mostrar un listado

Para mostrar todas las ofertas se utiliza foreach:

```php
<?php foreach($data['ofertas'] as $oferta) { ?>

    <h3><?= $oferta->getTitulo() ?></h3>

    <img src="../View/images/<?= $oferta->getImagen() ?>"
         width="200">

    <p><?= $oferta->getDescripcion() ?></p>

<?php } ?>
```

Pasos:
1. Recibir el array.
2. Recorrerlo con foreach.
3. Obtener los datos mediante getters.
4. Mostrar los datos con HTML.

### 4.3. Crear un formulario

```html
<form action="../Controller/grabaOferta.php"
      method="POST"
      enctype="multipart/form-data">

    <input type="text" name="titulo">

    <input type="file" name="imagen">

    <textarea name="descripcion"></textarea>

    <input type="submit" value="Aceptar">

</form>
```

Atributos:
- `action`: controlador que recibe los datos.
- `method="POST"`: método de envío.
- `enctype="multipart/form-data"`: permite subir archivos.
- `name`: identifica los campos.

### 4.4. Formulario de modificación

Los campos aparecen rellenos con los datos actuales.

```php
<form action="../Controller/updateOferta.php"
      method="POST"
      enctype="multipart/form-data">

    <input type="hidden" name="id"
           value="<?= $data['oferta']->getId() ?>">

    <input type="text" name="titulo"
           value="<?= $data['oferta']->getTitulo() ?>">

    <input type="hidden" name="imagenAnterior"
           value="<?= $data['oferta']->getImagen() ?>">

    <input type="file" name="imagen">

    <textarea name="descripcion"><?= $data['oferta']->getDescripcion() ?></textarea>

    <input type="submit" value="Aceptar">

</form>
```

`imagenAnterior` permite conservar la imagen si no se selecciona otra.

## 5. EL CONTROLADOR (CONTROLLER)

El controlador recibe peticiones, llama al modelo y carga las vistas.

### 5.1. Mostrar todos los registros

Archivo: index.php.

```php
<?php

require_once '../Model/Oferta.php';

$data['ofertas'] = Oferta::getOfertas();

include '../View/index_view.php';

?>
```

Pasos:
1. Incluir el modelo.
2. Llamar a getOfertas().
3. Guardar el resultado en $data.
4. Incluir la vista.

### 5.2. Mostrar un formulario vacío

Archivo: nuevaOferta.php.

```php
<?php

include '../View/nuevaOferta_view.php';

?>
```

Solo muestra el formulario, por eso no necesita acceder al modelo.

### 5.3. Guardar un registro

Archivo: grabaOferta.php.

```php
<?php

require_once '../Model/Oferta.php';

move_uploaded_file(
    $_FILES["imagen"]["tmp_name"],
    "../View/images/" . $_FILES["imagen"]["name"]
);

$oferta = new Oferta(
    "",
    $_POST['titulo'],
    $_FILES["imagen"]["name"],
    $_POST['descripcion']
);

$oferta->insert();

header("Location: ../Controller/index.php");

?>
```

Pasos:
1. Incluir el modelo.
2. Recuperar los datos del formulario.
3. Subir la imagen.
4. Crear un objeto.
5. Ejecutar insert().
6. Redirigir al listado.

Variables importantes:
- `$_POST['titulo']`: recupera el título.
- `$_POST['descripcion']`: recupera la descripción.
- `$_FILES['imagen']`: recupera la información del archivo.

### 5.4. Recuperar un registro para modificarlo

Archivo: actualizaOferta.php.

```php
<?php

require_once '../Model/Oferta.php';

$data['oferta'] =
    Oferta::getOfertaById($_REQUEST['id']);

include '../View/actualizaOferta_view.php';

?>
```

Pasos:
1. Incluir el modelo.
2. Recuperar el ID.
3. Buscar el registro.
4. Guardarlo en $data.
5. Cargar el formulario de modificación.

### 5.5. Modificar un registro

Archivo: updateOferta.php.

```php
<?php

require_once '../Model/Oferta.php';

$imagen = $_REQUEST['imagenAnterior'];

if ($_FILES["imagen"]["name"] != "") {

    move_uploaded_file(
        $_FILES["imagen"]["tmp_name"],
        "../View/images/" . $_FILES["imagen"]["name"]
    );

    $imagen = $_FILES["imagen"]["name"];
}

$oferta = new Oferta(
    $_REQUEST['id'],
    $_POST['titulo'],
    $imagen,
    $_POST['descripcion']
);

$oferta->update();

header("Location: ../Controller/index.php");

?>
```

Pasos:
1. Incluir el modelo.
2. Recuperar la imagen anterior.
3. Comprobar si hay imagen nueva.
4. Si existe, subirla.
5. Crear el objeto actualizado.
6. Ejecutar update().
7. Redirigir.

La condición:

```php
if ($_FILES["imagen"]["name"] != "")
```

comprueba si se ha seleccionado una imagen nueva.

### 5.6. Eliminar un registro

Archivo: borraOferta.php.

```php
<?php

require_once '../Model/Oferta.php';

$oferta = new Oferta($_GET['id']);

$oferta->delete();

header("Location: ../Controller/index.php");

?>
```

Pasos:
1. Incluir el modelo.
2. Recuperar el ID mediante GET.
3. Crear un objeto con ese ID.
4. Ejecutar delete().
5. Redirigir al listado.

## 6. Cómo funciona todo junto

### Crear un registro

```text
USUARIO
   |
   v
Pulsa "Nueva oferta"
   |
   v
Controller/nuevaOferta.php
   |
   v
View/nuevaOferta_view.php
   |
   v
Rellena el formulario
   |
   v
Controller/grabaOferta.php
   |
   v
Recoge POST y FILES
   |
   v
Crea objeto Oferta
   |
   v
Oferta->insert()
   |
   v
BASE DE DATOS
   |
   v
Redirige al listado
```

### Consultar registros

```text
Usuario entra en la página principal
              |
              v
       Controller/index.php
              |
              v
       Oferta::getOfertas()
              |
              v
       Modelo consulta MySQL
              |
              v
       Devuelve array de objetos
              |
              v
       Controlador guarda en $data
              |
              v
       Incluye index_view.php
              |
              v
       La vista muestra los registros
```

## 7. Reglas de MVC

### Modelo
- Crear una clase de conexión.
- Crear una clase por cada tabla.
- Definir atributos y constructor.
- Crear getters y setters cuando sean necesarios.
- Crear métodos para insertar, modificar, eliminar y consultar.

### Vista
- Contiene HTML, CSS y JavaScript.
- Recibe los datos mediante $data.
- No realiza consultas SQL.
- Los enlaces y formularios apuntan a controladores.

### Controlador
- Recibe los datos del usuario.
- Incluye las clases del modelo.
- Llama a los métodos del modelo.
- Prepara los datos mediante $data.
- Incluye las vistas.
- Gestiona las redirecciones.

## 8. Funciones PHP importantes

| Elemento | Función |
|---|---|
| require_once | Incluye un archivo una sola vez. |
| include | Incluye otro archivo. |
| new | Crea un objeto. |
| __construct() | Constructor de una clase. |
| private | Define un atributo privado. |
| public | Define un atributo público. |
| static | Permite llamar sin crear un objeto. |
| $this | Hace referencia al objeto actual. |
| PDO | Conexión con bases de datos. |
| exec() | Ejecuta INSERT, UPDATE y DELETE. |
| query() | Ejecuta consultas SQL. |
| fetchObject() | Recupera un registro como objeto. |
| rowCount() | Cuenta filas devueltas o afectadas. |
| $_POST | Recupera datos enviados mediante POST. |
| $_GET | Recupera datos enviados mediante GET. |
| $_REQUEST | Recupera variables de petición. |
| $_FILES | Recupera archivos enviados. |
| move_uploaded_file() | Guarda archivos subidos. |
| header() | Permite redirigir. |
| foreach | Recorre un array. |
| while | Repite mientras se cumpla una condición. |
| return | Devuelve un valor. |

## 9. Qué debes saber hacer para el examen

| Si te piden... | Debes saber... |
|---|---|
| Crear una tabla en MVC | Crear su clase en Model. |
| Conectar con MySQL | Crear connectDB(). |
| Insertar un registro | Crear insert() y su controlador. |
| Eliminar un registro | Crear delete() y su controlador. |
| Modificar un registro | Crear update() y sus formularios. |
| Mostrar todos | Crear getElementos() y un foreach. |
| Mostrar uno | Crear getElementoById($id). |
| Crear un formulario | Utilizar HTML y action hacia un controlador. |
| Subir una imagen | Utilizar $_FILES y move_uploaded_file(). |
| Mostrar información | Utilizar $data y getters. |

## 10. Esquema final para memorizar

```text
                 MVC
                  |
       ----------------------
       |          |         |
       v          v         v
     MODEL       VIEW   CONTROLLER
       |          |         |
       v          v         v
    BASE DE      HTML     LÓGICA
     DATOS       CSS       PHP
                 JS         |
                            |
                     COMUNICA MODEL
                        Y VIEW
```

### Regla de oro

- **MODELO = DATOS**
- **VISTA = PRESENTACIÓN**
- **CONTROLADOR = LÓGICA Y COORDINACIÓN**

### Los cinco métodos fundamentales

```php
insert();           // Insertar
delete();           // Eliminar
update();           // Modificar
getOfertas();       // Consultar todos
getOfertaById($id); // Consultar uno
```

**Consejo de estudio:** practica creando una clase de una tabla diferente, adaptando sus atributos y los cinco métodos. Después practica cómo conectar esa clase con un controlador y una vista.

Nota técnica: los ejemplos SQL utilizan concatenación para facilitar la comprensión del funcionamiento. En aplicaciones reales deben utilizarse consultas preparadas de PDO y validarse los datos y archivos recibidos.