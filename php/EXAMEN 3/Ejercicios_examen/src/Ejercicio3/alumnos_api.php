<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');
function salida(int $codigo, string $mensaje, mixed $datos = null): never
{
    http_response_code($codigo);
    echo json_encode(['codigo' => $codigo, 'mensaje' => $mensaje, 'datos' => $datos], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}
try {
    $db = conectar('servicios');
    $metodo = $_SERVER['REQUEST_METHOD'];
    if ($metodo === 'GET') {
        // Consultas solicitadas: alumnos por curso, alumnos por nombre y asignaturas de matrícula.
        if (isset($_GET['curso'])) {
            $q = $db->prepare('SELECT * FROM alumno WHERE curso=? ORDER BY apellidos,nombre');
            $q->execute([$_GET['curso']]);
        } elseif (isset($_GET['nombre'])) {
            $q = $db->prepare('SELECT * FROM alumno WHERE nombre LIKE ? ORDER BY apellidos,nombre');
            $q->execute(['%' . $_GET['nombre'] . '%']);
        } elseif (isset($_GET['matricula'])) {
            $q = $db->prepare('SELECT a.matricula,a.nombre,a.apellidos,a.curso,s.codigo,s.nombre AS asignatura
                FROM alumno a LEFT JOIN alumno_asignatura aa ON aa.matricula=a.matricula
                LEFT JOIN asignatura s ON s.codigo=aa.codigo_asignatura WHERE a.matricula=?');
            $q->execute([$_GET['matricula']]);
        } else {
            $q = $db->query('SELECT matricula,nombre,apellidos,curso FROM alumno ORDER BY apellidos,nombre');
        }
        $datos = $q->fetchAll();
        if (!$datos) salida(404, 'No se han encontrado datos.');
        salida(200, 'Consulta realizada correctamente.', $datos);
    }
    // Para POST/PUT/DELETE se recibe el objeto JSON en el cuerpo de la petición.
    $datos = json_decode(file_get_contents('php://input'), true) ?? [];
    if ($metodo === 'POST') {
        $matricula = trim($datos['matricula'] ?? '');
        $codigo = (int)($datos['codigo_asignatura'] ?? 0);
        if ($matricula === '' || $codigo <= 0) salida(400, 'Faltan matrícula o código de asignatura.');
        $q = $db->prepare('SELECT matricula FROM alumno WHERE matricula=?');
        $q->execute([$matricula]);
        if (!$q->fetch()) salida(404, 'El alumno no existe.');
        $q = $db->prepare('SELECT codigo FROM asignatura WHERE codigo=?');
        $q->execute([$codigo]);
        if (!$q->fetch()) salida(404, 'La asignatura no existe.');
        try {
            $q = $db->prepare('INSERT INTO alumno_asignatura(matricula,codigo_asignatura) VALUES(?,?)');
            $q->execute([$matricula, $codigo]);
        } catch (PDOException $e) {
            salida(409, 'El alumno ya está matriculado en esa asignatura.');
        }
        salida(200, 'Alumno matriculado correctamente.', ['matricula' => $matricula, 'codigo_asignatura' => $codigo]);
    }
    if ($metodo === 'PUT') {
        // En este ejercicio PUT cambia el curso/grupo del alumno y verifica antes su existencia.
        $matricula = trim($datos['matricula'] ?? '');
        $curso = trim($datos['curso'] ?? '');
        if ($matricula === '' || $curso === '') salida(400, 'Indica matrícula y nuevo curso.');
        $q = $db->prepare('SELECT matricula FROM alumno WHERE matricula=?');
        $q->execute([$matricula]);
        if (!$q->fetch()) salida(404, 'El alumno no existe; no se puede cambiar de grupo.');
        $q = $db->prepare('UPDATE alumno SET curso=? WHERE matricula=?');
        $q->execute([$curso, $matricula]);
        salida(200, 'Grupo del alumno actualizado.', ['matricula' => $matricula, 'curso' => $curso]);
    }
    if ($metodo === 'DELETE') {
        $matricula = trim($datos['matricula'] ?? '');
        if ($matricula === '') salida(400, 'Indica la matrícula del alumno.');
        $q = $db->prepare('DELETE FROM alumno WHERE matricula=?');
        $q->execute([$matricula]);
        if (!$q->rowCount()) salida(404, 'El alumno no existe; no se ha borrado.');
        // Las matrículas relacionadas se eliminan por la clave foránea ON DELETE CASCADE.
        salida(200, 'Alumno borrado correctamente.', ['matricula' => $matricula]);
    }
    header('Allow: GET, POST, PUT, DELETE');
    salida(405, 'Método HTTP no permitido.');
} catch (Throwable $e) {
    salida(500, 'Error interno del servidor.');
}
