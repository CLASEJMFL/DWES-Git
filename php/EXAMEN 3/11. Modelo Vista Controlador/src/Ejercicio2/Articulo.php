
<?php

require_once __DIR__ . "/../conexion.php";

class Articulo {

    private $id;
    private $titulo;
    private $fecha;
    private $contenido;

    public function __construct($id, $titulo, $fecha, $contenido) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->fecha = $fecha;
        $this->contenido = $contenido;
    }

    // Getters
    public function getId() {
        return $this->id;
    }

    public function getTitulo() {
        return $this->titulo;
    }

    public function getFecha() {
        return $this->fecha;
    }

    public function getContenido() {
        return $this->contenido;
    }

    // Insertar artículo
    public function insert() {

        $conexion = $GLOBALS["CONEXION"];

        $this->fecha = date("Y-m-d H:i:s");

        $sql = "INSERT INTO ARTICULO (titulo, fecha, contenido)
                VALUES (:titulo, :fecha, :contenido)";

        $consulta = $conexion->prepare($sql);

        $consulta->bindValue(":titulo", $this->titulo);
        $consulta->bindValue(":fecha", $this->fecha);
        $consulta->bindValue(":contenido", $this->contenido);

        $consulta->execute();

        $this->id = $conexion->lastInsertId();

        return true;
    }

    // Modificar artículo
    public function update() {

        $conexion = $GLOBALS["CONEXION"];

        $sql = "UPDATE ARTICULO
                SET titulo = :titulo,
                    contenido = :contenido
                WHERE id = :id";

        $consulta = $conexion->prepare($sql);

        $consulta->bindValue(":titulo", $this->titulo);
        $consulta->bindValue(":contenido", $this->contenido);
        $consulta->bindValue(":id", $this->id);

        return $consulta->execute();
    }

    // Eliminar artículo
    public function delete() {

        $conexion = $GLOBALS["CONEXION"];

        $sql = "DELETE FROM ARTICULO WHERE id = :id";

        $consulta = $conexion->prepare($sql);

        $consulta->bindValue(":id", $this->id);

        return $consulta->execute();
    }

    // Obtener todos los artículos
    public static function getArticulos() {

        $conexion = $GLOBALS["CONEXION"];

        $sql = "SELECT * FROM ARTICULO ORDER BY fecha DESC";

        $consulta = $conexion->prepare($sql);
        $consulta->execute();

        $resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);

        $articulos = array();

        foreach ($resultado as $fila) {

            $articulo = new Articulo(
                $fila["id"],
                $fila["titulo"],
                $fila["fecha"],
                $fila["contenido"]
            );

            $articulos[] = $articulo;
        }

        return $articulos;
    }

    // Obtener un artículo por su ID
    public static function getArticuloPorId($id) {

        $conexion = $GLOBALS["CONEXION"];

        $sql = "SELECT * FROM ARTICULO WHERE id = :id";

        $consulta = $conexion->prepare($sql);
        $consulta->bindValue(":id", $id, PDO::PARAM_INT);
        $consulta->execute();

        $fila = $consulta->fetch(PDO::FETCH_ASSOC);

        if ($fila) {
            return new Articulo(
                $fila["id"],
                $fila["titulo"],
                $fila["fecha"],
                $fila["contenido"]
            );
        }

        return null;
    }
}
