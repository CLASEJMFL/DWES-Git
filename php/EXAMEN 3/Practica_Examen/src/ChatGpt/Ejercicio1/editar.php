<?php
require_once __DIR__ . '/../../conexion.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $nombre = trim($_POST['nombre'] ?? '');
    $nota = filter_input(INPUT_POST, 'calificacion', FILTER_VALIDATE_FLOAT);
    if ($id < 1 || $nombre === '' || $nota === false || $nota === null || $nota < 0 || $nota > 10) {
        http_response_code(400);
        exit('Datos incorrectos');
    }
    $s = $CONEXION->prepare('UPDATE alumnos SET nombre=?,calificacion=? WHERE id=?');
    $s->execute([$nombre, $nota, $id]);
    header('Location: listar.php?limite=10');
    exit;
}
$id = (int)($_GET['id'] ?? 0);
$s = $CONEXION->prepare('SELECT * FROM alumnos WHERE id=?');
$s->execute([$id]);
$a = $s->fetch(PDO::FETCH_ASSOC);
if (!$a) {
    http_response_code(404);
    exit('Alumno no encontrado');
}
?>
<!doctype html>
<html lang="es">
<meta charset="utf-8">

<body>
    <h1>Editar alumno</h1>
    <form method="post"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><label>Nombre <input name="nombre" value="<?= htmlspecialchars($a['nombre']) ?>" required></label><label>Nota <input type="number" name="calificacion" min="0" max="10" step="0.01" value="<?= htmlspecialchars($a['calificacion']) ?>" required></label><button>Guardar</button></form>
</body>

</html>