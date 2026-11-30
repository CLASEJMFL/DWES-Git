<?php
require_once __DIR__ . '/../../../conexion.php';
class Producto
{
    private PDO $db;
    private ?int $id = null;
    private string $nombre = '';
    private float $precio = 0;
    private string $categoria = '';
    private string $proveedor = '';
    public function __construct()
    {
        global $CONEXION;
        $this->db = $CONEXION;
    }
    public function getId(): ?int
    {
        return $this->id;
    }
    public function setId(int $v): void
    {
        $this->id = $v;
    }
    public function getNombre(): string
    {
        return $this->nombre;
    }
    public function setNombre(string $v): void
    {
        $this->nombre = $v;
    }
    public function getPrecio(): float
    {
        return $this->precio;
    }
    public function setPrecio(float $v): void
    {
        $this->precio = $v;
    }
    public function getCategoria(): string
    {
        return $this->categoria;
    }
    public function setCategoria(string $v): void
    {
        $this->categoria = $v;
    }
    public function getProveedor(): string
    {
        return $this->proveedor;
    }
    public function setProveedor(string $v): void
    {
        $this->proveedor = $v;
    }
    public function todos(): array
    {
        return $this->db->query('SELECT * FROM productos ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }
    public function porId(int $id): array|false
    {
        $s = $this->db->prepare('SELECT * FROM productos WHERE id=?');
        $s->execute([$id]);
        return $s->fetch(PDO::FETCH_ASSOC);
    }
    public function porCategoria(string $v): array
    {
        $s = $this->db->prepare('SELECT * FROM productos WHERE categoria=?');
        $s->execute([$v]);
        return $s->fetchAll(PDO::FETCH_ASSOC);
    }
    public function porProveedor(string $v): array
    {
        $s = $this->db->prepare('SELECT * FROM productos WHERE proveedor=?');
        $s->execute([$v]);
        return $s->fetchAll(PDO::FETCH_ASSOC);
    }
    public function insertar(): bool
    {
        $s = $this->db->prepare('INSERT INTO productos(nombre,precio,categoria,proveedor) VALUES(?,?,?,?)');
        return $s->execute([$this->nombre, $this->precio, $this->categoria, $this->proveedor]);
    }
    public function modificar(): bool
    {
        $s = $this->db->prepare('UPDATE productos SET nombre=?,precio=?,categoria=?,proveedor=? WHERE id=?');
        return $s->execute([$this->nombre, $this->precio, $this->categoria, $this->proveedor, $this->id]);
    }
    public function eliminar(int $id): bool
    {
        $s = $this->db->prepare('DELETE FROM productos WHERE id=?');
        return $s->execute([$id]);
    }
}