<?php

abstract class Modelo {

    protected $conexion;

    public function __construct() {

        require_once __DIR__ . '/../../../conexion.php';

        $this->conexion = $CONEXION;
    }

    abstract public function insertar();

    abstract public function modificar();

    abstract public function eliminar($id);

    abstract public function obtenerTodos();

}