<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalles del alumno</title>
</head>
<body>
    <h1>Detalles del alumno</h1>

    <?php require __DIR__ . '/mensajes.php'; ?>

    <p>
        <b>Matrícula:</b> <?= htmlspecialchars($data['alumno']->getMatricula(), ENT_QUOTES, 'UTF-8') ?><br>
        <b>Nombre:</b> <?= htmlspecialchars($data['alumno']->getNombre() . ' ' . $data['alumno']->getApellidos(), ENT_QUOTES, 'UTF-8') ?><br>
        <b>Curso:</b> <?= htmlspecialchars($data['alumno']->getCurso(), ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p><a href="index.php">Volver al listado</a></p>

    <h2>Asignaturas matriculadas</h2>
    <?php if (empty($data['matriculadas'])): ?>
        <p>No está matriculado en ninguna asignatura.</p>
    <?php else: ?>
        <table border="1" cellpadding="10">
            <tr><th>Código</th><th>Asignatura</th><th>Acción</th></tr>
            <?php foreach ($data['matriculadas'] as $asignatura): ?>
                <tr>
                    <td><?= (int)$asignatura->getCodigo() ?></td>
                    <td><?= htmlspecialchars($asignatura->getNombre(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <a href="desmatricular.php?matricula=<?= urlencode($data['alumno']->getMatricula()) ?>&cod_asignatura=<?= (int)$asignatura->getCodigo() ?>"
                           onclick="return confirm('¿Desmatricular al alumno de esta asignatura?')"><button type="button">Desmatricular</button></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <h2>Matricular en una nueva asignatura</h2>
    <?php if (empty($data['disponibles'])): ?>
        <p>No quedan asignaturas disponibles.</p>
    <?php else: ?>
        <form action="matricular.php" method="post">
            <input type="hidden" name="matricula" value="<?= htmlspecialchars($data['alumno']->getMatricula(), ENT_QUOTES, 'UTF-8') ?>">
            <select name="cod_asignatura">
                <?php foreach ($data['disponibles'] as $asignatura): ?>
                    <option value="<?= (int)$asignatura->getCodigo() ?>"><?= htmlspecialchars($asignatura->getNombre(), ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>
            <input type="submit" value="Matricular">
        </form>
    <?php endif; ?>
</body>
</html>
