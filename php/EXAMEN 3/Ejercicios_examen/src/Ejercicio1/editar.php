<?php
require_once __DIR__ . '/../config.php';
$db = conectar('acceso');
$q = $db->prepare('SELECT * FROM alumno WHERE id=?');
$q->execute([(int)($_GET['id'] ?? 0)]);
$a = $q->fetch();
if (!$a) {
    http_response_code(404);
    exit('Alumno no encontrado');
}
?>
<!doctype html>
<html lang="es">
<meta charset="utf-8">
<title>Editar alumno</title>

<body>
    <h1>Actualizar alumno</h1>
    <form method="post" action="accion.php">
        <input type="hidden" name="accion" value="actualizar"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
        <label>Nombre <input name="nombre" required value="<?= htmlspecialchars($a['nombre'], ENT_QUOTES) ?>"></label>
        <label>Calificación <input name="calificacion" type="number" min="0" max="10" step=".01" required value="<?= htmlspecialchars($a['calificacion']) ?>"></label>
        <button>Guardar cambios</button>
    </form>
</body>

</html>