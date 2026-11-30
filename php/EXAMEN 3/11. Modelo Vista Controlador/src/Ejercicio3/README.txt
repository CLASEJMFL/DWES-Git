EJERCICIO 3 - CARRITO DE LA COMPRA

Estructura esperada en el ordenador:
  proyecto/
    docker-compose.yml
    Dockerfile
    src/
      Ejercicio3/
        index.php
        conexion.php
        Controller/
        Model/
        View/
        tickets/

El docker-compose.yml debe montar:
  - ./src:/var/www/html

Con esa estructura, abre:
  http://localhost:8080/Ejercicio3/

IMPORTANTE:
- Este proyecto se conecta al servicio MySQL llamado "db".
- La base de datos debe llamarse "ejercicios".
- Debe existir una tabla llamada "producto" con estas columnas:
  codigo, nombre, precio, stock.
- El usuario y contraseña configurados son root / root.
- conexion.php está incluido dentro de la carpeta Ejercicio3.
- Los archivos PHP se han guardado sin BOM y sin espacios antes de <?php.
