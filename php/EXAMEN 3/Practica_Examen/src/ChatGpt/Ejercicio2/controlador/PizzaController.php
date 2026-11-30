<?php
require_once __DIR__ . '/../modelo/Pizza.php';
class PizzaController
{
    private Pizza $modelo;
    public function __construct()
    {
        $this->modelo = new Pizza();
    }
    public function listar(): array
    {
        return $this->modelo->obtenerTodos();
    }
    public function buscar(int $id): array|false
    {
        return $this->modelo->obtenerPorId($id);
    }
    public function guardar(array $d): void
    {
        $p = new Pizza();
        $p->setNombre(trim($d['nombre'] ?? ''));
        $p->setIngredientes(trim($d['ingredientes'] ?? ''));
        $p->setPrecio((float)($d['precio'] ?? 0));
        if ($p->getNombre() === '' || $p->getPrecio() < 0) throw new InvalidArgumentException('Datos no válidos');
        if (!empty($d['id'])) {
            $p->setId((int)$d['id']);
            $p->modificar();
        } else {
            $p->insertar();
        }
    }
    public function borrar(int $id): void
    {
        $this->modelo->eliminar($id);
    }
}
