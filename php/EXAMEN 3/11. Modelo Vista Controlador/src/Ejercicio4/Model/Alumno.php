<?php
// Usa la conexión compartida de src/conexion.php ($CONEXION)
require_once __DIR__ . '/../../conexion.php';

class Alumno
{
    private $matricula;
    private $nombre;
    private $apellidos;
    private $curso;

    public function __construct($matricula, $nombre = '', $apellidos = '', $curso = '')
    {
        $this->matricula = $matricula;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->curso = $curso;
    }

    public function getMatricula() { return $this->matricula; }
    public function getNombre() { return $this->nombre; }
    public function getApellidos() { return $this->apellidos; }
    public function getCurso() { return $this->curso; }

    public function insert()
    {
        $conexion = $GLOBALS['CONEXION'];
        $sql = 'INSERT INTO alumno (matricula, nombre, apellidos, curso)
                VALUES (:matricula, :nombre, :apellidos, :curso)';
        $consulta = $conexion->prepare($sql);
        return $consulta->execute([
            ':matricula' => $this->matricula,
            ':nombre' => $this->nombre,
            ':apellidos' => $this->apellidos,
            ':curso' => $this->curso
        ]);
    }

    public function delete()
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare('DELETE FROM alumno WHERE matricula = :matricula');
        return $consulta->execute([':matricula' => $this->matricula]);
    }

    public static function getAlumnos()
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->query('SELECT matricula, nombre, apellidos, curso FROM alumno ORDER BY apellidos, nombre');
        $alumnos = [];
        while ($f = $consulta->fetch(PDO::FETCH_ASSOC)) {
            $alumnos[] = new Alumno($f['matricula'], $f['nombre'], $f['apellidos'], $f['curso']);
        }
        return $alumnos;
    }

    public static function getAlumnoById($matricula)
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare('SELECT matricula, nombre, apellidos, curso FROM alumno WHERE matricula = :matricula');
        $consulta->execute([':matricula' => $matricula]);
        $f = $consulta->fetch(PDO::FETCH_ASSOC);
        if (!$f) {
            return null;
        }
        return new Alumno($f['matricula'], $f['nombre'], $f['apellidos'], $f['curso']);
    }
}
