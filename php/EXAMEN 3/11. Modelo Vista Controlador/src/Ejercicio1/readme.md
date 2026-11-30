# Ejercicio 1 – Blog con PHP y MySQL

## 1. Objetivo

Crear un blog que tenga:
- Cabecera.
- Listado de artículos.
- Pie de página.

Los artículos se almacenan en una base de datos MySQL.

Cada artículo contiene:
- `id`: identificador único autoincremental.
- `titulo`: título del artículo.
- `fecha`: fecha de publicación.
- `contenido`: texto del artículo.

## 2. Base de datos

Creamos la tabla `ARTICULO`:

```sql
CREATE TABLE ARTICULO (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    fecha DATETIME NOT NULL,
    contenido TEXT NOT NULL
);
```

- `AUTO_INCREMENT`: genera automáticamente el identificador.
- `PRIMARY KEY`: identifica de forma única cada artículo.
- `NOT NULL`: obliga a introducir un valor.

## 3. Clase BlogDB

Su función es gestionar la conexión con la base de datos.

Utilizamos PDO para conectar PHP con MySQL.

Datos de conexión:
- Base de datos: `ejercicios`.
- Usuario: `root`.
- Contraseña: `root`.
- Host: `db`.

La clase centraliza la conexión para que otras clases puedan utilizarla sin repetir el código.

## 4. Clase Articulo

Representa un artículo del blog y contiene los mismos atributos que la tabla:

```php
private $id;
private $titulo;
private $fecha;
private $contenido;
```

### Constructor

Recibe los datos del artículo y los asigna a sus atributos.

El `id` puede ser opcional porque MySQL lo genera automáticamente.

### Métodos obligatorios

**`insert()`**

Inserta un artículo nuevo en la base de datos.

Consulta SQL:

```sql
INSERT INTO ARTICULO (titulo, fecha, contenido)
VALUES (?, ?, ?);
```

La fecha se puede generar automáticamente con:

```php
date('Y-m-d H:i:s');
```

**`delete()`**

Elimina un artículo utilizando su identificador.

```sql
DELETE FROM ARTICULO WHERE id = ?;
```

**`getArticulos()`**

Obtiene todos los artículos de la base de datos y los devuelve en un array.

```sql
SELECT * FROM ARTICULO ORDER BY fecha DESC;
```

## 5. Vista del blog

La vista muestra los artículos obtenidos de la base de datos.

Debe presentar:
- Cabecera del blog.
- Título de cada artículo.
- Fecha de publicación.
- Contenido.
- Pie de página.

Se utiliza un `foreach` para recorrer el array de artículos y mostrarlos.

## 6. Relación con los apartados del enunciado

| Apartado | Solución |
|---|---|
| a) Cabecera, artículos y pie | Vista del blog. |
| b) Datos de los artículos | Tabla `ARTICULO`. |
| c) Identificador automático | `AUTO_INCREMENT`. |
| d) Fecha del sistema | `date('Y-m-d H:i:s')`. |
| e) Clase BlogDB | Gestiona la conexión PDO. |
| f) Clase Articulo | Atributos y constructor. |
| g) Métodos insert y delete | Insertan y eliminan artículos. |
| h) Método getArticulos() | Devuelve todos los artículos en un array. |

## 7. Conceptos importantes para el examen

- **PDO:** permite conectar PHP con la base de datos.
- **Constructor:** inicializa los atributos de un objeto.
- **AUTO_INCREMENT:** genera identificadores automáticamente.
- **INSERT:** introduce registros.
- **DELETE:** elimina registros.
- **SELECT:** consulta registros.
- **Consultas preparadas:** permiten ejecutar consultas SQL pasando parámetros de forma segura.
- **Array:** almacena los artículos obtenidos de la base de datos.
- **foreach:** recorre los artículos para mostrarlos.

## 8. Funcionamiento general

1. `BlogDB` establece la conexión con MySQL.
2. `Articulo` representa los artículos y realiza las operaciones sobre ellos.
3. `getArticulos()` recupera los artículos de la base de datos.
4. La vista recorre el array y muestra los artículos en el blog.