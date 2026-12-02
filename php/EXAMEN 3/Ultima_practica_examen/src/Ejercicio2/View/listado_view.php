<?php
// Comprobamos que se hayan recibido los alumnos.
$alumnos = $data["alumnos"] ?? [];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>MVC - Alumnos</title>
    <style>
        body {
            font-family: Arial;
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 15px
        }

        table {
            border-collapse: collapse;
            width: 100%
        }

        td,
        th {
            border: 1px solid #bbb;
            padding: 8px
        }

        th {
            background: #eaf1f7
        }
    </style>
</head>

<body>
    <h1>Ejercicio 2: MVC - Alumnos</h1>
    <p><a href="../../index.php">← Menú principal</a> | <a href="nuevo.php">Añadir alumno</a></p>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Nota</th>
            <th>Módulo</th>
            <th>Grupo</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($alumnos as $a): ?><tr>
                <td><?= $a->getId() ?></td>
                <td><?= htmlspecialchars($a->getNombre()) ?></td>
                <td><?= $a->getNota() ?></td>
                <td><?= htmlspecialchars($a->getModulo()) ?></td>
                <td><?= htmlspecialchars($a->getGrupo()) ?></td>
                <td><a href="editar.php?id=<?= $a->getId() ?>">Editar</a>
                    <form style="display:inline" method="POST" action="borrar.php" onsubmit="return confirm('¿Borrar alumno?')">
                        <input type="hidden" name="id" value="<?= $a->getId() ?>"><button>Eliminar</button></form>
                </td>
            </tr><?php endforeach; ?>
    </table>
</body>

</html>