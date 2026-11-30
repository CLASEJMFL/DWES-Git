<?php
require_once __DIR__ . '/../conexion.php';

class Producto
{
    private $codigo;
    private $nombre;
    private $precio;
    private $stock;

    public function __construct($codigo, $nombre, $precio, $stock)
    {
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    public function reponer($cantidad)
    {
        global $CONEXION;
        $cantidad = (int)$cantidad;
        if ($cantidad <= 0) {
            return false;
        }

        $sql = 'UPDATE producto SET stock = stock + :cantidad WHERE codigo = :codigo';
        $consulta = $CONEXION->prepare($sql);
        $consulta->execute([':cantidad' => $cantidad, ':codigo' => $this->codigo]);

        if ($consulta->rowCount() > 0) {
            $this->stock += $cantidad;
            return true;
        }
        return false;
    }

    public function vender($cantidad)
    {
        global $CONEXION;
        $cantidad = (int)$cantidad;
        if ($cantidad <= 0 || $cantidad > $this->stock) {
            return false;
        }

        $sql = 'UPDATE producto SET stock = stock - :cantidad WHERE codigo = :codigo AND stock >= :cantidad';
        $consulta = $CONEXION->prepare($sql);
        $consulta->execute([':cantidad' => $cantidad, ':codigo' => $this->codigo]);

        if ($consulta->rowCount() > 0) {
            $this->stock -= $cantidad;
            return true;
        }
        return false;
    }

    public function getCodigo() { return $this->codigo; }
    public function getNombre() { return $this->nombre; }
    public function getPrecio() { return $this->precio; }
    public function getStock() { return $this->stock; }

    public static function getProductos()
    {
        global $CONEXION;
        $consulta = $CONEXION->query('SELECT codigo, nombre, precio, stock FROM producto ORDER BY codigo');
        $productos = [];
        while ($fila = $consulta->fetch()) {
            $productos[] = new Producto($fila['codigo'], $fila['nombre'], $fila['precio'], $fila['stock']);
        }
        return $productos;
    }

    public static function getProductoById($codigo)
    {
        global $CONEXION;
        $consulta = $CONEXION->prepare('SELECT codigo, nombre, precio, stock FROM producto WHERE codigo = :codigo');
        $consulta->execute([':codigo' => $codigo]);
        $fila = $consulta->fetch();

        if (!$fila) {
            return null;
        }
        return new Producto($fila['codigo'], $fila['nombre'], $fila['precio'], $fila['stock']);
    }
}
