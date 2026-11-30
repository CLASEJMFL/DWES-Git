<?php
require_once __DIR__ . '/../../conexion.php';

// Tabla alumno_asignatura (matricula, cod_asignatura)
class Matricula
{
    private $matricula;
    private $codAsignatura;

    public function __construct($matricula, $codAsignatura)
    {
        $this->matricula = $matricula;
        $this->codAsignatura = $codAsignatura;
    }

    public function getMatricula() { return $this->matricula; }
    public function getCodAsignatura() { return $this->codAsignatura; }

    public function insert()
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare(
            'INSERT IGNORE INTO alumno_asignatura (matricula, cod_asignatura) VALUES (:matricula, :cod)');
        return $consulta->execute([':matricula' => $this->matricula, ':cod' => $this->codAsignatura]);
    }

    public function delete()
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare(
            'DELETE FROM alumno_asignatura WHERE matricula = :matricula AND cod_asignatura = :cod');
        return $consulta->execute([':matricula' => $this->matricula, ':cod' => $this->codAsignatura]);
    }
}
