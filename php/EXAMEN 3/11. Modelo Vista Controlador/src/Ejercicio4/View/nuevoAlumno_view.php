<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Añadir alumno</title>
</head>
<body>
    <h1>Añadir alumno</h1>

    <?php require __DIR__ . '/mensajes.php'; ?>

    <form action="grabarAlumno.php" method="post">
        <p>Matrícula: <input type="text" name="matricula" maxlength="20" required></p>
        <p>Nombre: <input type="text" name="nombre" maxlength="50" required></p>
        <p>Apellidos: <input type="text" name="apellidos" maxlength="100" required></p>
        <p>Curso: <input type="text" name="curso" maxlength="50" required></p>
        <p>
            <input type="submit" value="Guardar">
            <a href="index.php">Cancelar</a>
        </p>
    </form>
</body>
</html>
