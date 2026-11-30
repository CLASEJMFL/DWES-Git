<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Listado de alumnos</title>
</head>
<body>
    <h1>Listado de alumnos</h1>

    <?php require __DIR__ . '/mensajes.php'; ?>

    <p>
        <a href="nuevoAlumno.php"><button type="button">Añadir Alumno</button></a>
        <a href="asignaturas.php"><button type="button">Asignaturas</button></a>
    </p>

    <?php if (empty($data['alumnos'])): ?>
        <p>No hay alumnos registrados.</p>
    <?php else: ?>
        <table border="1" cellpadding="10">
            <tr><th>Matrícula</th><th>Nombre</th><th>Apellidos</th><th>Curso</th><th>Acciones</th></tr>
            <?php foreach ($data['alumnos'] as $alumno): ?>
                <tr>
                    <td><?= htmlspecialchars($alumno->getMatricula(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($alumno->getNombre(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($alumno->getApellidos(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($alumno->getCurso(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <a href="detalles.php?matricula=<?= urlencode($alumno->getMatricula()) ?>"><button type="button">Detalles</button></a>
                        <a href="borrarAlumno.php?matricula=<?= urlencode($alumno->getMatricula()) ?>"
                           onclick="return confirm('¿Eliminar este alumno?')"><button type="button">Borrar</button></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
