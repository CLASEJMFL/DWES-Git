<?php
require_once __DIR__ . '/../../conexion.php';

// Tabla usuario (id, nombre, pass, rol). 'pass' guarda el hash de la contraseña.
class Usuario
{
    private $id;
    private $nombre;
    private $pass;
    private $rol;

    public function __construct($id, $nombre = '', $pass = '', $rol = 'cliente')
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->pass = $pass;
        $this->rol = $rol;
    }

    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getRol() { return $this->rol; }

    // Compara la contraseña escrita con el hash guardado
    public function comprobarPass($passEscrita)
    {
        return password_verify($passEscrita, $this->pass);
    }

    // $this->pass debe llegar en claro; en la BD se guarda cifrada
    public function insert()
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare('INSERT INTO usuario (nombre, pass, rol) VALUES (:nombre, :pass, :rol)');
        $ok = $consulta->execute([
            ':nombre' => $this->nombre,
            ':pass' => password_hash($this->pass, PASSWORD_DEFAULT),
            ':rol' => $this->rol
        ]);
        $this->id = $conexion->lastInsertId();
        return $ok;
    }

    public static function getUsuarioByNombre($nombre)
    {
        $conexion = $GLOBALS['CONEXION'];
        $consulta = $conexion->prepare('SELECT id, nombre, pass, rol FROM usuario WHERE nombre = :nombre');
        $consulta->execute([':nombre' => $nombre]);
        $fila = $consulta->fetch(PDO::FETCH_ASSOC);

        if (!$fila) {
            return null;
        }
        return new Usuario($fila['id'], $fila['nombre'], $fila['pass'], $fila['rol']);
    }
}
