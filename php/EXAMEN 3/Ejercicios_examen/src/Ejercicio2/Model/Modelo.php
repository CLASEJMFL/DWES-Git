<?php
require_once __DIR__ . '/../../config.php';

// Clase abstracta: concentra atributos comunes y obliga a implementar operaciones CRUD.
abstract class Modelo {
    protected PDO $db;
    public function __construct(string $base) { $this->db = conectar($base); }
    abstract public function insert(): bool;
    abstract public function update(): bool;
    abstract public function delete(): bool;
    abstract public static function getAll(): array;
}
