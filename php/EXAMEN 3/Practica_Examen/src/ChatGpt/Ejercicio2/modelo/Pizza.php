<?php
require_once __DIR__ . '/Modelo.php';
class Pizza extends Modelo
{
    private ?int $id = null;
    private string $nombre = '';
    private string $ingredientes = '';
    private float $precio = 0;

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getNombre(): string
    {
        return $this->nombre;
    }
    public function getPrecio(): float
    {
        return $this->precio;
    }
    public function getIngredientes(): string
    {
        return $this->ingredientes;
    }

    // Setters
    public function setId(int $v): void
    {
        $this->id = $v;
    }

    public function setNombre(string $v): void
    {
        $this->nombre = $v;
    }

    public function setIngredientes(string $v): void
    {
        $this->ingredientes = $v;
    }

    public function setPrecio(float $v): void
    {
        $this->precio = $v;
    }

    // Insertar
    public function insertar(): bool
    {
        $s = $this->db->prepare('INSERT INTO pizzas(nombre,ingredientes,precio) VALUES(?,?,?)');
        return $s->execute([$this->nombre, $this->ingredientes, $this->precio]);
    }
    // Modificar
    public function modificar(): bool
    {
        $s = $this->db->prepare('UPDATE pizzas SET nombre=?,ingredientes=?,precio=? WHERE id=?');
        return $s->execute([$this->nombre, $this->ingredientes, $this->precio, $this->id]);
    }
    // Eliminar
    public function eliminar(int $id): bool
    {
        $s = $this->db->prepare('DELETE FROM pizzas WHERE id=?');
        return $s->execute([$id]);
    }
    // Obtener todos
    public function obtenerTodos(): array
    {
        return $this->db->query('SELECT * FROM pizzas ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    }
    // Obtener por id
    public function obtenerPorId(int $id): array|false
    {
        $s = $this->db->prepare('SELECT * FROM pizzas WHERE id=?');
        $s->execute([$id]);
        return $s->fetch(PDO::FETCH_ASSOC);
    }
}
