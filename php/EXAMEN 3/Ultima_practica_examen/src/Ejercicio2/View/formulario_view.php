<?php
// Indicamos que alumno puede ser un objeto Alumno o null.
/** @var Alumno|null $alumno */

// Comprobamos si estamos editando.
$edicion = isset($alumno) && $alumno instanceof Alumno;
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title><?= $edicion ? "Editar" : "Nuevo" ?> alumno</title>
</head>

<body>
    <h1><?= $edicion ? "Editar" : "Nuevo" ?> alumno</h1>

    <form method="POST" action="<?= $edicion ? "actualizar.php" : "guardar.php" ?>">

        <?php if ($edicion): ?>
            <input type="hidden" name="id" value="<?= $alumno->getId() ?>">
        <?php endif; ?>

        Nombre:
        <input
            name="nombre"
            required
            value="<?= $edicion ? htmlspecialchars($alumno->getNombre()) : "" ?>"
        ><br>

        Nota:
        <input
            name="nota"
            type="number"
            min="0"
            max="10"
            step="0.01"
            required
            value="<?= $edicion ? $alumno->getNota() : "" ?>"
        ><br>

        Módulo:
        <select name="modulo">
            <?php foreach (["PHP", "Java", "HTML", "CSS", "DAW"] as $m): ?>
                <option <?= $edicion && $alumno->getModulo() === $m ? "selected" : "" ?>>
                    <?= $m ?>
                </option>
            <?php endforeach; ?>
        </select><br>

        Grupo:
        <select name="grupo">
            <option <?= $edicion && $alumno->getGrupo() === "A" ? "selected" : "" ?>>A</option>
            <option <?= $edicion && $alumno->getGrupo() === "B" ? "selected" : "" ?>>B</option>
        </select><br>

        <button type="submit">Guardar</button>
    </form>

    <p><a href="index.php">Volver al listado</a></p>
</body>

</html>
