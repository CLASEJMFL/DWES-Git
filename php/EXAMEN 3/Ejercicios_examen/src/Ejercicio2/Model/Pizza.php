<?php
require_once __DIR__ . '/Modelo.php';

// Modelo concreto: cada objeto representa una fila de la tabla pizza.
class Pizza extends Modelo {
    private ?int $id;
    private string $nombre;
    private string $ingredientes;
    private float $precio;

    public function __construct(?int $id=null, string $nombre='', string $ingredientes='', float $precio=0) {
        parent::__construct('mvc');
        $this->id=$id; $this->nombre=$nombre; $this->ingredientes=$ingredientes; $this->precio=$precio;
    }
    public function getId(): ?int { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function setNombre(string $v): void { $this->nombre=$v; }
    public function getIngredientes(): string { return $this->ingredientes; }
    public function setIngredientes(string $v): void { $this->ingredientes=$v; }
    public function getPrecio(): float { return $this->precio; }
    public function setPrecio(float $v): void { $this->precio=$v; }

    public function insert(): bool {
        $q=$this->db->prepare('INSERT INTO pizza(nombre,ingredientes,precio) VALUES(?,?,?)');
        return $q->execute([$this->nombre,$this->ingredientes,$this->precio]);
    }
    public function update(): bool {
        $q=$this->db->prepare('UPDATE pizza SET nombre=?,ingredientes=?,precio=? WHERE id=?');
        return $q->execute([$this->nombre,$this->ingredientes,$this->precio,$this->id]);
    }
    public function delete(): bool {
        $q=$this->db->prepare('DELETE FROM pizza WHERE id=?');
        return $q->execute([$this->id]);
    }
    public static function getAll(): array {
        $db=conectar('mvc');
        $filas=$db->query('SELECT * FROM pizza ORDER BY id')->fetchAll();
        return array_map(fn($f)=>new Pizza((int)$f['id'],$f['nombre'],$f['ingredientes'],(float)$f['precio']),$filas);
    }
    public static function getById(int $id): ?Pizza {
        $db=conectar('mvc'); $q=$db->prepare('SELECT * FROM pizza WHERE id=?'); $q->execute([$id]); $f=$q->fetch();
        return $f ? new Pizza((int)$f['id'],$f['nombre'],$f['ingredientes'],(float)$f['precio']) : null;
    }
}
