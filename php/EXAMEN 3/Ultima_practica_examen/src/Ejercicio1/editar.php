<?php
require_once "../conexion.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$stmt = $CONEXION->prepare("SELECT * FROM alumnos WHERE id=:id");
$stmt->execute([":id" => $id]);
$a = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$a) {
    http_response_code(404);
    die("Alumno no encontrado");
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar alumno</title>
</head>

<body>
    <h1>Editar alumno</h1>
    <form action="actualizar.php" method="POST">
        <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
        Nombre <input name="nombre" required value="<?= htmlspecialchars($a["nombre"]) ?>"><br>
        Nota <input name="nota" type="number" min="0" max="10" step="0.01" required value="<?= htmlspecialchars($a["nota"]) ?>"><br>
        Módulo <select name="modulo"><?php foreach (["PHP", "Java", "HTML", "CSS", "DAW"] as $m): ?><option <?= $a["modulo"] === $m ? "selected" : "" ?>><?= $m ?></option><?php endforeach; ?></select><br>
        Grupo <select name="grupo">
            <option <?= $a["grupo"] === "A" ? "selected" : "" ?>>A</option>
            <option <?= $a["grupo"] === "B" ? "selected" : "" ?>>B</option>
        </select><br>
        <button>Guardar cambios</button>
    </form>
    <p><a href="index.php">Cancelar</a></p>
</body>

</html>