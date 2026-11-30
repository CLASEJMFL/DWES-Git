<?php
// Usa la conexión compartida de src/conexion.php ($CONEXION)
require_once __DIR__ . '/../../conexion.php';

class Producto
{
    private $codigo;
    private $nombre;
    private $precio;
    private $stock;

    public function __construct($codigo, $nombre = '', $precio = 0, $stock = 0)
    {
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    public function getCodigo() { return $this->codigo; }
    public function getNombre() { return $this->nombre; }
    public function getPrecio() { return $this->precio; }
    public function getStock() { return $this->stock; }

    // Alta de un producto nuevo (solo admin)
    public function insert()
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare('INSERT INTO producto (nombre, precio, stock) VALUES (:nombre, :precio, :stock)');
        $ok = $consulta->execute([
            ':nombre' => $this->nombre,
            ':precio' => $this->precio,
            ':stock' => $this->stock
        ]);
        $this->codigo = $conexion->lastInsertId();
        return $ok;
    }

    // Baja de un producto (también desaparece de las cestas: ON DELETE CASCADE)
    public function delete()
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare('DELETE FROM producto WHERE codigo = :codigo');
        return $consulta->execute([':codigo' => $this->codigo]);
    }

    public function reponer($cantidad)
    {
        $conexion = $GLOBALS['CONEXION'];
        $cantidad = (int)$cantidad;
        if ($cantidad <= 0) {
            return false;
        }

        $consulta = $conexion->prepare('UPDATE producto SET stock = stock + :cantidad WHERE codigo = :codigo');
        $consulta->execute([':cantidad' => $cantidad, ':codigo' => $this->codigo]);

        if ($consulta->rowCount() > 0) {
            $this->stock += $cantidad;
            return true;
        }
        return false;
    }

    public function vender($cantidad)
    {
        $conexion = $GLOBALS['CONEXION'];
        $cantidad = (int)$cantidad;
        if ($cantidad <= 0 || $cantidad > $this->stock) {
            return false;
        }

        $consulta = $conexion->prepare('UPDATE producto SET stock = stock - :cantidad WHERE codigo = :codigo AND stock >= :cantidad');
        $consulta->execute([':cantidad' => $cantidad, ':codigo' => $this->codigo]);

        if ($consulta->rowCount() > 0) {
            $this->stock -= $cantidad;
            return true;
        }
        return false;
    }

    public static function getProductos()
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->query('SELECT codigo, nombre, precio, stock FROM producto ORDER BY codigo');
        $productos = [];
        while ($fila = $consulta->fetch(PDO::FETCH_ASSOC)) {
            $productos[] = new Producto($fila['codigo'], $fila['nombre'], $fila['precio'], $fila['stock']);
        }
        return $productos;
    }

    public static function getProductoById($codigo)
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare('SELECT codigo, nombre, precio, stock FROM producto WHERE codigo = :codigo');
        $consulta->execute([':codigo' => $codigo]);
        $fila = $consulta->fetch(PDO::FETCH_ASSOC);

        if (!$fila) {
            return null;
        }
        return new Producto($fila['codigo'], $fila['nombre'], $fila['precio'], $fila['stock']);
    }
}
