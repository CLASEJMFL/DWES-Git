
<?php
// Incluimos el archivo de conexión PDO que está en la carpeta src.
require_once __DIR__ . "/../../conexion.php";

// Clase Alumno: representa un alumno y permite realizar operaciones CRUD en la base de datos.
class Alumno
{
    private ?int $id;
    private string $nombre;
    private float $nota;
    private string $modulo;
    private string $grupo;

    // Constructor: inicializa los atributos del alumno con los datos recibidos.
    public function __construct(?int $id, string $nombre, float $nota, string $modulo, string $grupo)
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->nota = $nota;
        $this->modulo = $modulo;
        $this->grupo = $grupo;
    }

    // GETTERS: permiten consultar el valor de los atributos privados.
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getNota(): float
    {
        return $this->nota;
    }

    public function getModulo(): string
    {
        return $this->modulo;
    }

    public function getGrupo(): string
    {
        return $this->grupo;
    }

    // SETTERS: permiten modificar el valor de los atributos privados.
    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function setNombre(string $v): void
    {
        $this->nombre = $v;
    }

    public function setNota(float $v): void
    {
        $this->nota = $v;
    }

    public function setModulo(string $v): void
    {
        $this->modulo = $v;
    }

    public function setGrupo(string $v): void
    {
        $this->grupo = $v;
    }

    // CONEXIÓN: obtiene el objeto PDO definido en conexion.php.
    private static function db(): PDO
    {
        global $CONEXION;
        return $CONEXION;
    }

    // INSERT: guarda un nuevo alumno en la tabla alumnos.
    public function insert(): void
    {
        $db = self::db();
        $q = $db->prepare("INSERT INTO alumnos(nombre, nota, modulo, grupo) VALUES(?,?,?,?)");
        $q->execute([$this->nombre, $this->nota, $this->modulo, $this->grupo]);
    }

    // UPDATE: modifica los datos del alumno cuyo id coincide con el objeto.
    public function update(): void
    {
        $db = self::db();
        $q = $db->prepare("UPDATE alumnos SET nombre=?, nota=?, modulo=?, grupo=? WHERE id=?");
        $q->execute([$this->nombre, $this->nota, $this->modulo, $this->grupo, $this->id]);
    }

    // DELETE: elimina de la tabla el alumno cuyo id coincide con el objeto.
    public function delete(): void
    {
        $db = self::db();
        $q = $db->prepare("DELETE FROM alumnos WHERE id=?");
        $q->execute([$this->id]);
    }

    // GET ALUMNOS: obtiene todos los alumnos de la base de datos y los convierte en objetos Alumno.
    public static function getAlumnos(): array
    {
        $db = self::db();
        $q = $db->query("SELECT * FROM alumnos ORDER BY id");

        $resultado = [];

        foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $resultado[] = new Alumno(
                (int)$r["id"],
                $r["nombre"],
                (float)$r["nota"],
                $r["modulo"],
                $r["grupo"]
            );
        }

        return $resultado;
    }

    // GET ALUMNO BY ID: busca un alumno por su id y devuelve un 404 si no existe.
    // Busca un alumno por su ID y devuelve null si no existe.
    public static function getAlumnoById(int $id): ?Alumno
    {
        $db = self::db();
        $q = $db->prepare("SELECT * FROM alumnos WHERE id=?");
        $q->execute([$id]);

        $r = $q->fetch(PDO::FETCH_ASSOC);

        if (!$r) {
            return null;
        }

        return new Alumno(
            (int)$r["id"],
            $r["nombre"],
            (float)$r["nota"],
            $r["modulo"],
            $r["grupo"]
        );
    }
}
