<?php
require_once __DIR__ . '/../../conexion.php';
require_once __DIR__ . '/Producto.php';

// Tabla cesta (id_cliente, cod_producto, cantidad): una fila por producto de cada cliente.
// Sustituye al $_SESSION['carrito'] del Ejercicio 3.
class Cesta
{
    // Devuelve un array de ['producto' => Producto, 'cantidad' => int]
    public static function getLineas($idCliente)
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare(
            'SELECT p.codigo, p.nombre, p.precio, p.stock, c.cantidad
             FROM cesta c
             JOIN producto p ON p.codigo = c.cod_producto
             WHERE c.id_cliente = :cliente
             ORDER BY p.codigo');
        $consulta->execute([':cliente' => $idCliente]);

        $lineas = [];
        while ($f = $consulta->fetch(PDO::FETCH_ASSOC)) {
            $lineas[] = [
                'producto' => new Producto($f['codigo'], $f['nombre'], $f['precio'], $f['stock']),
                'cantidad' => (int)$f['cantidad']
            ];
        }
        return $lineas;
    }

    // Unidades de un producto que el cliente ya tiene en su cesta
    public static function getCantidad($idCliente, $codProducto)
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare('SELECT cantidad FROM cesta WHERE id_cliente = :cliente AND cod_producto = :producto');
        $consulta->execute([':cliente' => $idCliente, ':producto' => $codProducto]);
        $f = $consulta->fetch(PDO::FETCH_ASSOC);
        return $f ? (int)$f['cantidad'] : 0;
    }

    // Suma una unidad (si no hay fila, la crea)
    public static function anadir($idCliente, $codProducto)
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare(
            'INSERT INTO cesta (id_cliente, cod_producto, cantidad) VALUES (:cliente, :producto, 1)
             ON DUPLICATE KEY UPDATE cantidad = cantidad + 1');
        return $consulta->execute([':cliente' => $idCliente, ':producto' => $codProducto]);
    }

    // Resta una unidad; si llega a 0 borra la fila
    public static function quitar($idCliente, $codProducto)
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare('UPDATE cesta SET cantidad = cantidad - 1 WHERE id_cliente = :cliente AND cod_producto = :producto');
        $consulta->execute([':cliente' => $idCliente, ':producto' => $codProducto]);
        $consulta = $conexion->prepare('DELETE FROM cesta WHERE id_cliente = :cliente AND cod_producto = :producto AND cantidad <= 0');
        return $consulta->execute([':cliente' => $idCliente, ':producto' => $codProducto]);
    }

    public static function vaciar($idCliente)
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare('DELETE FROM cesta WHERE id_cliente = :cliente');
        return $consulta->execute([':cliente' => $idCliente]);
    }
}
