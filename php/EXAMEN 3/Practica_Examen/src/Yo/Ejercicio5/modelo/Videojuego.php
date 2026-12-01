<?php
class Videojuego extends Modelo
{
    private $id;
    private $nombre;
    private $plataforma;
    private $genero;
    private $precio;


    /**
     * Get the value of id
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set the value of id
     */
    public function setId($id): self
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of nombre
     */
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * Set the value of nombre
     */
    public function setNombre($nombre): self
    {
        $this->nombre = $nombre;

        return $this;
    }

    /**
     * Get the value of plataforma
     */
    public function getPlataforma()
    {
        return $this->plataforma;
    }

    /**
     * Set the value of plataforma
     */
    public function setPlataforma($plataforma): self
    {
        $this->plataforma = $plataforma;

        return $this;
    }

    /**
     * Get the value of genero
     */
    public function getGenero()
    {
        return $this->genero;
    }

    /**
     * Set the value of genero
     */
    public function setGenero($genero): self
    {
        $this->genero = $genero;

        return $this;
    }

    /**
     * Get the value of precio
     */
    public function getPrecio()
    {
        return $this->precio;
    }

    /**
     * Set the value of precio
     */
    public function setPrecio($precio): self
    {
        $this->precio = $precio;

        return $this;
    }
    // Insertar un nuevo videojuego
    public function insertar()
    {

        $sql = "INSERT INTO videojuegos (nombre, plataforma, genero, precio)
            VALUES (:nombre, :plataforma, :genero, :precio)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':nombre' => $this->nombre,
            ':plataforma' => $this->plataforma,
            ':genero' => $this->genero,
            ':precio' => $this->precio
        ]);
    }
    // Modificar un videojuego por su id 
    public function modificar()
    {

        $sql = "UPDATE videojuegos
            SET nombre = :nombre,
                plataforma = :plataforma,
                genero = :genero,
                precio = :precio
            WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':nombre' => $this->nombre,
            ':plataforma' => $this->plataforma,
            ':genero' => $this->genero,
            ':precio' => $this->precio,
            ':id' => $this->id
        ]);
    }
    // Eliminar un videojuego por su id
    public function eliminar($id)
    {

        $sql = "DELETE FROM videojuegos WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':id' => $id
        ]);
    }
    // Select de todos los datos de la base de datos
    public function obtenerTodos()
    {

        $sql = "SELECT * FROM videojuegos";

        $consulta = $this->conexion->prepare($sql);

        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
}
