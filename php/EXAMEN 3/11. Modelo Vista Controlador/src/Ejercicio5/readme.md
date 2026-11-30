# Ejercicio 5 – Carrito de la compra con usuarios (MVC)

Evolución del carrito del Ejercicio 3 añadiendo control de acceso.
Se abre en `http://localhost:8080/Ejercicio5/`.

## Estructura

```
Ejercicio5/
  index.php          -> redirige a Controller/index.php
  Model/             -> Producto.php, Usuario.php, Cesta.php
  View/              -> vistas (*_view.php) y mensajes.php
  Controller/        -> controladores (sesion.php lleva el control de acceso)
  tickets/           -> tickets de compra generados (se crea al comprar)
```

Los modelos usan la conexión PDO de `src/conexion.php` (`$CONEXION`).

## Base de datos

Se reutiliza la tabla `producto` del Ejercicio 3 y se añaden en `init.sql`:

- `usuario (id AUTO_INCREMENT, nombre, pass, rol)`: `rol` es `admin` o `cliente`.
  `pass` guarda el hash generado con `password_hash()`, nunca la contraseña en claro.
- `cesta (id_cliente, cod_producto, cantidad)`: una fila por producto de cada cliente.

Usuarios de prueba (ya incluidos en `init.sql`):

| Usuario | Contraseña | Rol |
|---|---|---|
| admin | admin123 | admin |
| cliente | cliente123 | cliente |

## Funcionamiento

- En la página principal hay que iniciar sesión. También se puede registrar un cliente nuevo.
- `Controller/index.php` carga una vista distinta según el rol:
  - **admin** (`index_admin_view.php`): añadir y eliminar productos y añadir stock. No puede comprar.
  - **cliente** (`index_view.php`, `carrito_view.php`): solo puede comprar.
- Cada controlador llama a `requiereRol('admin')` o `requiereRol('cliente')`, así que
  escribir la URL a mano tampoco permite saltarse los permisos.
- La cesta del cliente se guarda en la tabla `cesta`, no en la sesión: si el cliente inicia
  sesión desde otro dispositivo, sus productos siguen ahí.
- Al añadir se comprueba que las unidades de la cesta no superen el stock.
- **Comprar** resta el stock, vacía la cesta (todo en una transacción), guarda el ticket en
  `tickets/` y ofrece abrirlo en otra pestaña.
