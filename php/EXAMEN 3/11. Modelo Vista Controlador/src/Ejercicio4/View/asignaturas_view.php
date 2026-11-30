<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Asignaturas</title>
</head>
<body>
    <h1>Asignaturas</h1>

    <?php require __DIR__ . '/mensajes.php'; ?>

    <p><a href="index.php">Volver al listado de alumnos</a></p>

    <form action="grabarAsignatura.php" method="post">
        <input type="text" name="nombre" maxlength="100" placeholder="Nombre de la asignatura" required>
        <input type="submit" value="Añadir asignatura">
    </form>

    <?php if (empty($data['asignaturas'])): ?>
        <p>No hay asignaturas registradas.</p>
    <?php else: ?>
        <table border="1" cellpadding="10">
            <tr><th>Código</th><th>Nombre</th><th>Acción</th></tr>
            <?php foreach ($data['asignaturas'] as $asignatura): ?>
                <tr>
                    <td><?= (int)$asignatura->getCodigo() ?></td>
                    <td><?= htmlspecialchars($asignatura->getNombre(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <a href="borrarAsignatura.php?codigo=<?= (int)$asignatura->getCodigo() ?>"
                           onclick="return confirm('¿Eliminar la asignatura? Se desmatricularán sus alumnos.')"><button type="button">Eliminar</button></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
