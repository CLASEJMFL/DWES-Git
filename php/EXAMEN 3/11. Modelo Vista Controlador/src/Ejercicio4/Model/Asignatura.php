<?php
require_once __DIR__ . '/../../conexion.php';

class Asignatura
{
    private $codigo;
    private $nombre;

    public function __construct($codigo, $nombre = '')
    {
        $this->codigo = $codigo;
        $this->nombre = $nombre;
    }

    public function getCodigo() { return $this->codigo; }
    public function getNombre() { return $this->nombre; }

    public function insert()
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare('INSERT INTO asignatura (nombre) VALUES (:nombre)');
        $ok = $consulta->execute([':nombre' => $this->nombre]);
        $this->codigo = $conexion->lastInsertId();
        return $ok;
    }

    // Las matrículas asociadas se borran solas (ON DELETE CASCADE)
    public function delete()
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare('DELETE FROM asignatura WHERE codigo = :codigo');
        return $consulta->execute([':codigo' => $this->codigo]);
    }

    public static function getAsignaturas()
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->query('SELECT codigo, nombre FROM asignatura ORDER BY nombre');
        $asignaturas = [];
        while ($f = $consulta->fetch(PDO::FETCH_ASSOC)) {
            $asignaturas[] = new Asignatura($f['codigo'], $f['nombre']);
        }
        return $asignaturas;
    }

    // Asignaturas en las que está matriculado el alumno
    public static function getAsignaturasDeAlumno($matricula)
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare(
            'SELECT a.codigo, a.nombre
             FROM asignatura a
             JOIN alumno_asignatura aa ON aa.cod_asignatura = a.codigo
             WHERE aa.matricula = :matricula
             ORDER BY a.nombre');
        $consulta->execute([':matricula' => $matricula]);
        $asignaturas = [];
        while ($f = $consulta->fetch(PDO::FETCH_ASSOC)) {
            $asignaturas[] = new Asignatura($f['codigo'], $f['nombre']);
        }
        return $asignaturas;
    }

    // Asignaturas en las que NO está matriculado (las del desplegable)
    public static function getAsignaturasDisponibles($matricula)
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare(
            'SELECT codigo, nombre FROM asignatura
             WHERE codigo NOT IN (SELECT cod_asignatura FROM alumno_asignatura WHERE matricula = :matricula)
             ORDER BY nombre');
        $consulta->execute([':matricula' => $matricula]);
        $asignaturas = [];
        while ($f = $consulta->fetch(PDO::FETCH_ASSOC)) {
            $asignaturas[] = new Asignatura($f['codigo'], $f['nombre']);
        }
        return $asignaturas;
    }
}
