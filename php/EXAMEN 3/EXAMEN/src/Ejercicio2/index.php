<?php

// Por cada carpeta que se aleje le poneis .. mas hasta llegar a conexion.
require_once "../conexion.php";

// Consultar todos los alumnos
$sql = "SELECT * FROM alumnos";

// Importante la variable esta en mayus.
$stmt = $CONEXION->query($sql);

// Obtener todos los alumnos
$alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Lista de alumnos</title>
</head>

<body>

    <h1>Lista de alumnos</h1>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Nota</th>
            <th>Módulo</th>
            <th>Grupo</th>
        </tr>

        <?php foreach ($alumnos as $alumno): ?>
            <tr>
                <td><?= $alumno["id"] ?></td>
                <td><?= htmlspecialchars($alumno["nombre"]) ?></td>
                <td><?= $alumno["nota"] ?></td>
                <td><?= htmlspecialchars($alumno["modulo"]) ?></td>
                <td><?= htmlspecialchars($alumno["grupo"]) ?></td>
            </tr>
        <?php endforeach; ?>

    </table>
    <a href="index.php">-- VOLVER PAGINA PRINCIPAL --</a>
</body>

</html>