<?php
require_once __DIR__ . '/../../../conexion.php';
abstract class Modelo
{
    protected PDO $db;
    public function __construct()
    {
        global $CONEXION;
        $this->db = $CONEXION;
    }
    abstract public function insertar(): bool;
    abstract public function modificar(): bool;
    abstract public function eliminar(int $id): bool;
    abstract public function obtenerTodos(): array;
}
