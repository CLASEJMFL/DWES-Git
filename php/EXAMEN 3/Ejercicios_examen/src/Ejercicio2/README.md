# EJERCICIO 2 — MODELO VISTA CONTROLADOR (MVC)

## 1. Objetivo del ejercicio

El objetivo es desarrollar una aplicación web utilizando el patrón de arquitectura **Modelo Vista Controlador (MVC)**.

En este ejercicio practicamos:

- Crear una clase abstracta.
- Crear un modelo que herede de esa clase.
- Definir atributos privados.
- Utilizar constructores, getters y setters.
- Conectar el modelo con una base de datos.
- Crear métodos para insertar, consultar, modificar y borrar registros.
- Separar el modelo, el controlador y las vistas.
- Recoger información de formularios.
- Ejecutar acciones desde el controlador.
- Redirigir al usuario después de realizar una operación.

Para practicarlo utilizamos el ejemplo de una pizzería.

La aplicación trabaja con una base de datos llamada `mvc` y una tabla llamada `pizza`.

---

## 2. ¿Qué es MVC?

MVC es un patrón de arquitectura que divide una aplicación en tres partes:

1. **Modelo (Model):** contiene los datos y la lógica para acceder a la base de datos.
2. **Vista (View):** muestra la información al usuario mediante HTML y formularios.
3. **Controlador (Controller):** recibe las acciones del usuario, llama al modelo y decide qué vista mostrar.

La idea es separar responsabilidades para que el código esté organizado y sea más fácil de mantener.

### Esquema de funcionamiento

```text
              USUARIO
                 |
                 v
             CONTROLADOR
                 |
          -----------------
          |               |
          v               v
        MODELO           VISTA
          |               |
          v               v
     BASE DE DATOS    HTML / FORMULARIOS
          |
          v
       RESULTADO
          |
          v
      CONTROLADOR
          |
          v
         VISTA
```

Por ejemplo, cuando queremos borrar una pizza:

1. El usuario pulsa el botón Borrar.
2. El formulario envía la petición al controlador.
3. El controlador recupera el identificador de la pizza.
4. El controlador obtiene el objeto del modelo.
5. El modelo ejecuta el DELETE en la base de datos.
6. El controlador redirige al listado.
7. La vista muestra las pizzas restantes.

---

## 3. Estructura de archivos

El ejercicio está organizado de esta manera:

```text
Ejercicio2/
│
├── Model/
│   ├── Modelo.php
│   └── Pizza.php
│
├── Controller/
│   └── PizzaController.php
│
├── View/
│   ├── lista.php
│   └── formulario.php
│
├── accion.php
└── index.php
```

Cada carpeta tiene una función:

| Archivo | Función |
|---|---|
| `Model/Modelo.php` | Clase abstracta que define las operaciones comunes. |
| `Model/Pizza.php` | Modelo concreto que representa una pizza. |
| `Controller/PizzaController.php` | Controlador que gestiona las acciones. |
| `View/lista.php` | Muestra las pizzas existentes. |
| `View/formulario.php` | Formulario para crear o modificar pizzas. |
| `accion.php` | Recibe las acciones y llama al controlador. |
| `index.php` | Punto de entrada de la aplicación. |

---

## 4. Base de datos

La base de datos se llama `mvc`.

Primero se selecciona:

```sql
USE mvc;
```

Después se crea la tabla:

```sql
CREATE TABLE IF NOT EXISTS pizza (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    ingredientes VARCHAR(255) NOT NULL,
    precio DECIMAL(7,2) NOT NULL
);
```

Explicación de los campos:

- `id`: identificador de cada pizza.
- `INT`: número entero.
- `AUTO_INCREMENT`: genera un identificador automáticamente.
- `PRIMARY KEY`: identifica de forma única cada registro.
- `nombre`: nombre de la pizza.
- `VARCHAR(100)`: texto de hasta 100 caracteres.
- `ingredientes`: descripción de los ingredientes.
- `VARCHAR(255)`: texto de hasta 255 caracteres.
- `precio`: precio de la pizza.
- `DECIMAL(7,2)`: número decimal con dos posiciones decimales.
- `NOT NULL`: obliga a introducir un valor.

Se insertan dos pizzas de ejemplo:

```sql
INSERT INTO pizza (nombre, ingredientes, precio) VALUES
('Margarita','Tomate, mozzarella y albahaca',8.50),
('Cuatro quesos','Mozzarella, gorgonzola, parmesano y cheddar',10.50);
```

`INSERT INTO` sirve para introducir nuevos registros en la tabla.

---

## 5. Modelo abstracto: Modelo.php

El modelo es la parte de MVC que se encarga de trabajar con los datos.

En este ejercicio tenemos una clase abstracta llamada `Modelo`.

```php
abstract class Modelo {
    protected PDO $db;

    public function __construct(string $base) {
        $this->db = conectar($base);
    }

    abstract public function insert(): bool;
    abstract public function update(): bool;
    abstract public function delete(): bool;
    abstract public static function getAll(): array;
}
```

### 5.1. ¿Qué es una clase abstracta?

Una clase abstracta es una clase que sirve como base para otras clases.

No se puede utilizar directamente para crear objetos.

Por ejemplo, no podemos hacer:

```php
$modelo = new Modelo('mvc');
```

En su lugar, creamos una clase que herede de ella.

En nuestro ejercicio, la clase `Pizza` hereda de `Modelo`.

### 5.2. ¿Qué significa protected?

```php
protected PDO $db;
```

`protected` significa que el atributo puede utilizarse dentro de la propia clase y también desde las clases que hereden de ella.

En este caso, `$db` almacena la conexión PDO.

### 5.3. Constructor

```php
public function __construct(string $base) {
    $this->db = conectar($base);
}
```

El constructor se ejecuta automáticamente cuando creamos un objeto.

- `__construct()`: método constructor.
- `$base`: recibe el nombre de la base de datos.
- `conectar($base)`: crea la conexión PDO.
- `$this->db`: guarda la conexión dentro del objeto.

Por ejemplo:

```php
$pizza = new Pizza();
```

Cuando se crea el objeto, se ejecuta el constructor de la clase padre mediante `parent::__construct()`.

### 5.4. Métodos abstractos

```php
abstract public function insert(): bool;
abstract public function update(): bool;
abstract public function delete(): bool;
abstract public static function getAll(): array;
```

Estos métodos indican las operaciones que deben implementar las clases hijas.

- `insert()`: insertar un registro.
- `update()`: modificar un registro.
- `delete()`: borrar un registro.
- `getAll()`: recuperar todos los registros.

`bool` indica que el método devuelve un valor booleano: `true` o `false`.

`array` indica que devuelve un array.

La clase `Pizza` debe implementar estos métodos.

---

## 6. Modelo concreto: Pizza.php

La clase `Pizza` representa cada pizza de la aplicación.

```php
class Pizza extends Modelo {
```

`extends` indica que Pizza hereda de Modelo.

Por tanto, Pizza recibe los elementos de la clase padre y debe implementar sus métodos abstractos.

### 6.1. Atributos privados

```php
private ?int $id;
private string $nombre;
private string $ingredientes;
private float $precio;
```

Los atributos representan las columnas de la tabla.

- `$id`: identificador.
- `$nombre`: nombre de la pizza.
- `$ingredientes`: ingredientes.
- `$precio`: precio.

Tipos utilizados:

- `int`: entero.
- `string`: texto.
- `float`: número decimal.
- `?int`: entero o `null`.

`private` significa que estos atributos solo pueden accederse directamente desde la propia clase.

Esto se relaciona con la encapsulación: protegemos los atributos y controlamos su acceso mediante métodos.

### 6.2. Constructor de Pizza

```php
public function __construct(
    ?int $id = null,
    string $nombre = '',
    string $ingredientes = '',
    float $precio = 0
) {
    parent::__construct('mvc');

    $this->id = $id;
    $this->nombre = $nombre;
    $this->ingredientes = $ingredientes;
    $this->precio = $precio;
}
```

El constructor recibe los datos de una pizza.

`parent::__construct('mvc')` llama al constructor de la clase padre, es decir, al constructor de `Modelo`.

Así se establece la conexión con la base de datos.

Después guardamos los valores recibidos en los atributos del objeto mediante `$this`.

### 6.3. ¿Qué significa $this?

`$this` hace referencia al objeto actual.

Por ejemplo:

```php
$this->nombre = $nombre;
```

Significa que guardamos el valor recibido en el atributo `nombre` del objeto actual.

---

## 7. Getters y setters

Como los atributos son privados, necesitamos métodos para obtener y modificar sus valores.

Estos métodos se llaman getters y setters.

### 7.1. Getters

Un getter devuelve el valor de un atributo.

```php
public function getNombre(): string {
    return $this->nombre;
}
```

- `public`: puede utilizarse desde fuera de la clase.
- `getNombre()`: nombre del método.
- `string`: indica el tipo de dato que devuelve.
- `return`: devuelve el valor.

Otros ejemplos:

```php
public function getId(): ?int {
    return $this->id;
}

public function getIngredientes(): string {
    return $this->ingredientes;
}

public function getPrecio(): float {
    return $this->precio;
}
```

### 7.2. Setters

Un setter modifica el valor de un atributo.

```php
public function setNombre(string $v): void {
    $this->nombre = $v;
}
```

- `$v`: recibe el nuevo valor.
- `$this->nombre`: atributo que queremos modificar.
- `void`: indica que el método no devuelve ningún valor.

Otros ejemplos:

```php
public function setIngredientes(string $v): void {
    $this->ingredientes = $v;
}

public function setPrecio(float $v): void {
    $this->precio = $v;
}
```

Los getters y setters permiten acceder a los atributos sin tener que hacerlos públicos.

---

## 8. Métodos CRUD del modelo

Los métodos CRUD son los encargados de ejecutar las operaciones SQL.

### 8.1. Insertar: insert()

```php
public function insert(): bool {
    $q = $this->db->prepare(
        'INSERT INTO pizza(nombre,ingredientes,precio)
         VALUES(?,?,?)'
    );

    return $q->execute([
        $this->nombre,
        $this->ingredientes,
        $this->precio
    ]);
}
```

Explicación:

1. `prepare()` prepara la consulta SQL.
2. `INSERT INTO` indica que queremos insertar una pizza.
3. Los signos `?` representan los valores que se introducirán.
4. `execute()` ejecuta la consulta con los valores del objeto.
5. `return` devuelve el resultado de la operación.

Utilizamos los atributos del propio objeto:

```php
$this->nombre
$this->ingredientes
$this->precio
```

Así no necesitamos pasar todos los valores otra vez al método.

### 8.2. Modificar: update()

```php
public function update(): bool {
    $q = $this->db->prepare(
        'UPDATE pizza
         SET nombre=?, ingredientes=?, precio=?
         WHERE id=?'
    );

    return $q->execute([
        $this->nombre,
        $this->ingredientes,
        $this->precio,
        $this->id
    ]);
}
```

`UPDATE` modifica los datos de un registro.

- `SET`: establece los nuevos valores.
- `WHERE id=?`: indica qué pizza queremos modificar.

El identificador es necesario para modificar únicamente la pizza seleccionada.

### 8.3. Borrar: delete()

```php
public function delete(): bool {
    $q = $this->db->prepare(
        'DELETE FROM pizza WHERE id=?'
    );

    return $q->execute([$this->id]);
}
```

`DELETE FROM` elimina un registro de la tabla.

La condición `WHERE id=?` permite borrar solamente la pizza cuyo identificador coincide con el del objeto.

### 8.4. Consultar todos: getAll()

```php
public static function getAll(): array {
    $db = conectar('mvc');

    $filas = $db->query(
        'SELECT * FROM pizza ORDER BY id'
    )->fetchAll();

    return array_map(
        fn($f) => new Pizza(
            (int)$f['id'],
            $f['nombre'],
            $f['ingredientes'],
            (float)$f['precio']
        ),
        $filas
    );
}
```

Este método recupera todas las pizzas de la tabla.

Explicación:

- `static`: permite llamar al método sin crear previamente un objeto.
- `SELECT *`: recupera todas las columnas.
- `ORDER BY id`: ordena por identificador.
- `fetchAll()`: recupera todos los registros.
- `array_map()`: aplica una función a cada elemento del array.
- `new Pizza(...)`: transforma cada fila en un objeto Pizza.

El resultado no es simplemente un array de filas: es un array de objetos `Pizza`.

Por eso después podemos utilizar los getters para mostrar sus datos.

### 8.5. Consultar una pizza: getById()

```php
public static function getById(int $id): ?Pizza {
    $db = conectar('mvc');

    $q = $db->prepare(
        'SELECT * FROM pizza WHERE id=?'
    );

    $q->execute([$id]);

    $f = $q->fetch();

    return $f
        ? new Pizza(
            (int)$f['id'],
            $f['nombre'],
            $f['ingredientes'],
            (float)$f['precio']
        )
        : null;
}
```

Este método busca una pizza por su identificador.

- `int $id`: recibe el identificador.
- `fetch()`: obtiene el registro.
- `?Pizza`: indica que devuelve un objeto Pizza o `null`.
- Si encuentra el registro, crea un objeto.
- Si no lo encuentra, devuelve `null`.

Se utiliza para recuperar una pizza antes de editarla o borrarla.

---

## 9. Controlador: PizzaController.php

El controlador es el intermediario entre el modelo y las vistas.

Se encarga de:

- Recibir las acciones del usuario.
- Recoger los datos del formulario.
- Crear objetos del modelo.
- Llamar a los métodos del modelo.
- Seleccionar la vista correspondiente.
- Redirigir después de una operación.

### 9.1. Mostrar el listado: index()

```php
public function index(): void {
    $pizzas = Pizza::getAll();

    require __DIR__ . '/../View/lista.php';
}
```

Primero llamamos a `Pizza::getAll()` para recuperar todas las pizzas.

Después incluimos la vista:

```php
require __DIR__ . '/../View/lista.php';
```

La variable `$pizzas` está disponible dentro de la vista porque se ha definido antes de incluirla.

### 9.2. Guardar una pizza: guardar()

```php
public function guardar(): void {
    $id = ($_POST['id'] ?? '') !== ''
        ? (int)$_POST['id']
        : null;

    $pizza = new Pizza(
        $id,
        trim($_POST['nombre'] ?? ''),
        trim($_POST['ingredientes'] ?? ''),
        (float)($_POST['precio'] ?? 0)
    );

    if (
        $pizza->getNombre() === '' ||
        $pizza->getPrecio() <= 0
    ) {
        http_response_code(400);
        exit('Datos de pizza no válidos.');
    }

    $id ? $pizza->update() : $pizza->insert();

    header('Location: ../index.php');
    exit;
}
```

Vamos por partes:

**Primero:** recuperamos el identificador.

Si existe, se trata de una modificación. Si no existe, se trata de un alta.

**Segundo:** creamos un objeto Pizza con los datos recibidos por POST.

**Tercero:** comprobamos que el nombre no esté vacío y que el precio sea positivo.

**Cuarto:** utilizamos un operador ternario:

```php
$id ? $pizza->update() : $pizza->insert();
```

Significa:

- Si `$id` tiene un valor, ejecutamos `update()`.
- Si `$id` es `null` o no tiene valor, ejecutamos `insert()`.

**Quinto:** redirigimos al listado.

### 9.3. Borrar una pizza: borrar()

```php
public function borrar(): void {
    $pizza = Pizza::getById(
        (int)($_POST['id'] ?? 0)
    );

    if (!$pizza) {
        http_response_code(404);
        exit('Pizza no encontrada.');
    }

    $pizza->delete();

    header('Location: ../index.php');
    exit;
}
```

Funcionamiento:

1. Recibimos el identificador por POST.
2. Buscamos la pizza con `getById()`.
3. Si no existe, devolvemos un error 404.
4. Si existe, llamamos a `delete()`.
5. Redirigimos al listado.

Es importante recuperar primero el objeto porque el método `delete()` utiliza el atributo `$this->id`.

### 9.4. Editar una pizza: editar()

```php
public function editar(): void {
    $pizza = Pizza::getById(
        (int)($_GET['id'] ?? 0)
    );

    if (!$pizza) {
        http_response_code(404);
        exit('Pizza no encontrada.');
    }

    require __DIR__ . '/../View/formulario.php';
}
```

Recibimos el identificador por GET, buscamos la pizza y mostramos el formulario con sus datos.

---

## 10. Vistas: carpeta View

Las vistas son la parte visual de la aplicación.

Se encargan de mostrar información y formularios, pero no deberían contener las consultas SQL.

### 10.1. Vista lista.php

Esta vista recibe el array de objetos `$pizzas` y los muestra en una tabla.

```php
foreach ($pizzas as $pizza):
```

`foreach` recorre todas las pizzas.

Para mostrar sus datos utilizamos los getters:

```php
$pizza->getNombre();
$pizza->getIngredientes();
$pizza->getPrecio();
```

Por ejemplo:

```php
<td>
    <?= htmlspecialchars($pizza->getNombre()) ?>
</td>
```

`htmlspecialchars()` evita que el contenido se interprete como código HTML.

En la tabla también aparecen los enlaces y formularios para editar y borrar.

### 10.2. Formulario de borrado

```php
<form method="post" action="accion.php">
    <input type="hidden" name="accion" value="borrar">

    <input
        type="hidden"
        name="id"
        value="<?= $pizza->getId() ?>"
    >

    <button>Borrar</button>
</form>
```

El formulario envía:

- La acción `borrar`.
- El identificador de la pizza.

Se utiliza POST para enviar la acción de borrado.

### 10.3. Vista formulario.php

Esta vista se utiliza tanto para insertar como para modificar una pizza.

```php
<form method="post" action="accion.php">
    <input type="hidden" name="accion" value="guardar">

    <input
        type="hidden"
        name="id"
        value="<?= $pizza?->getId() ?? '' ?>"
    >
</form>
```

La expresión:

```php
$pizza?->getId()
```

Utiliza el operador nullsafe.

Si `$pizza` contiene un objeto, llama a `getId()`.

Si `$pizza` es `null`, no intenta llamar al método y devuelve `null`.

El operador:

```php
?? ''
```

establece una cadena vacía como valor alternativo.

Por tanto:

- En un alta, el identificador estará vacío.
- En una modificación, el identificador tendrá el valor de la pizza.

Los campos del formulario se rellenan con getters:

```php
$pizza?->getNombre()
$pizza?->getIngredientes()
$pizza?->getPrecio()
```

Así reutilizamos el mismo formulario para las dos operaciones.

---

## 11. Archivo accion.php

Este archivo recibe las acciones y llama al método correspondiente del controlador.

```php
require_once __DIR__ . '/Controller/PizzaController.php';

$c = new PizzaController();

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';
```

Primero incluimos el controlador y creamos su objeto.

Después recogemos la acción mediante POST o GET.

A continuación:

```php
if ($accion === 'guardar') {
    $c->guardar();

} elseif ($accion === 'borrar') {
    $c->borrar();

} elseif ($accion === 'editar') {
    $c->editar();

} else {
    http_response_code(400);
    echo 'Acción no válida.';
}
```

Según el valor recibido se ejecuta un método.

| Acción | Método del controlador |
|---|---|
| `guardar` | `guardar()` |
| `borrar` | `borrar()` |
| `editar` | `editar()` |

Si la acción no es válida, devolvemos un código HTTP 400.

---

## 12. Archivo index.php

Es el punto de entrada de la aplicación.

```php
require_once __DIR__ . '/Controller/PizzaController.php';

$controlador = new PizzaController();

$controlador->index();
```

Primero incluimos el controlador.

Después creamos su objeto.

Por último llamamos a `index()`, que recupera las pizzas y carga la vista del listado.

De esta forma, no necesitamos escribir las consultas SQL en `index.php`.

---

## 13. Recorrido completo de las operaciones

### Alta de una pizza

```text
Usuario
  |
  v
Formulario de lista.php
  |
  v
POST a accion.php
  |
  v
PizzaController::guardar()
  |
  v
Crear objeto Pizza
  |
  v
Pizza::insert()
  |
  v
INSERT INTO pizza
  |
  v
Redirección al listado
```

### Modificación de una pizza

```text
Usuario pulsa Editar
  |
  v
GET accion.php?accion=editar&id=1
  |
  v
PizzaController::editar()
  |
  v
Pizza::getById(1)
  |
  v
Mostrar formulario con los datos
  |
  v
Usuario modifica y envía POST
  |
  v
PizzaController::guardar()
  |
  v
Pizza::update()
  |
  v
UPDATE pizza
  |
  v
Volver al listado
```

### Borrado de una pizza

```text
Usuario pulsa Borrar
  |
  v
Formulario POST
  |
  v
accion.php
  |
  v
PizzaController::borrar()
  |
  v
Pizza::getById()
  |
  v
Pizza::delete()
  |
  v
DELETE FROM pizza
  |
  v
Volver al listado
```

---

## 14. Cómo ejecutar el ejercicio

Desde la carpeta principal del proyecto:

```bash
docker compose up --build -d
```

Después accedemos a:

```text
http://localhost:8080
```

Y entramos en:

```text
http://localhost:8080/Ejercicio2/
```

Para detener Docker:

```bash
docker compose down
```

Si queremos reiniciar las bases de datos desde cero:

```bash
docker compose down -v
docker compose up --build -d
```

**Atención:** el segundo procedimiento elimina los datos almacenados en los volúmenes de Docker.

---

## 15. Resumen de conceptos para estudiar

| Concepto | Significado |
|---|---|
| MVC | Arquitectura que separa modelo, vista y controlador. |
| Model | Parte que gestiona los datos y el acceso a la base de datos. |
| View | Parte que muestra la información y los formularios. |
| Controller | Recibe acciones y coordina modelo y vista. |
| `abstract` | Declara una clase o método abstracto. |
| `extends` | Permite heredar de otra clase. |
| `protected` | Accesible desde la clase y sus clases hijas. |
| `private` | Accesible únicamente desde la propia clase. |
| `public` | Accesible desde fuera de la clase. |
| `__construct()` | Constructor de una clase. |
| `parent::` | Accede a métodos o al constructor de la clase padre. |
| `$this` | Hace referencia al objeto actual. |
| Getter | Método que obtiene el valor de un atributo. |
| Setter | Método que modifica el valor de un atributo. |
| `static` | Método que pertenece a la clase y no necesita un objeto para llamarse. |
| `void` | El método no devuelve ningún valor. |
| `bool` | El método devuelve `true` o `false`. |
| `array` | El método devuelve un array. |
| `?int` | Puede ser un entero o `null`. |
| `prepare()` | Prepara una consulta SQL. |
| `execute()` | Ejecuta una consulta. |
| `fetch()` | Recupera un registro. |
| `fetchAll()` | Recupera todos los registros. |
| `INSERT INTO` | Inserta registros. |
| `UPDATE` | Modifica registros. |
| `DELETE FROM` | Elimina registros. |
| `SELECT` | Consulta registros. |
| `foreach` | Recorre un array. |
| `require` | Incluye otro archivo PHP. |
| `header()` | Envía cabeceras HTTP o redirige. |
| `http_response_code()` | Establece un código de respuesta HTTP. |

---

## 16. Preguntas típicas de examen

**1. ¿Qué es MVC?**

Es un patrón de arquitectura que divide la aplicación en modelo, vista y controlador.

**2. ¿Qué hace el modelo?**

Representa los datos y contiene los métodos para acceder a la base de datos.

**3. ¿Qué hace la vista?**

Muestra la información al usuario mediante HTML y formularios.

**4. ¿Qué hace el controlador?**

Recibe las acciones, llama al modelo y decide qué vista mostrar.

**5. ¿Qué es una clase abstracta?**

Es una clase que sirve como base para otras clases y que no puede instanciarse directamente.

**6. ¿Para qué sirve extends?**

Para indicar que una clase hereda de otra.

**7. ¿Qué diferencia hay entre private, protected y public?**

- `private`: solo se accede desde la propia clase.
- `protected`: se accede desde la clase y sus clases hijas.
- `public`: se puede acceder desde fuera de la clase.

**8. ¿Qué es un getter?**

Un método que devuelve el valor de un atributo.

**9. ¿Qué es un setter?**

Un método que modifica el valor de un atributo.

**10. ¿Para qué sirve $this?**

Para hacer referencia al objeto actual.

**11. ¿Para qué sirve parent::__construct()?**

Para llamar al constructor de la clase padre.

**12. ¿Qué hace insert()?**

Inserta un nuevo registro en la base de datos.

**13. ¿Qué hace update()?**

Modifica un registro existente.

**14. ¿Qué hace delete()?**

Elimina un registro.

**15. ¿Qué diferencia hay entre getAll() y getById()?**

`getAll()` recupera todos los registros; `getById()` recupera uno concreto mediante su identificador.

**16. ¿Por qué usamos objetos en lugar de trabajar siempre con arrays?**

Porque permiten representar cada pizza como una entidad con atributos y métodos propios.

**17. ¿Por qué reutilizamos el formulario?**

Porque podemos utilizarlo tanto para crear una pizza como para modificarla, rellenando los campos con los datos existentes cuando corresponda.

---

## 17. Idea principal del ejercicio

El objetivo fundamental es aprender a organizar una aplicación utilizando MVC.

El modelo contiene los datos y las operaciones SQL, la vista muestra la información y los formularios, y el controlador recibe las acciones y coordina el funcionamiento.

La clase abstracta establece los métodos que debe implementar el modelo concreto `Pizza`, que representa cada pizza mediante atributos privados, getters, setters y métodos CRUD.