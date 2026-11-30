<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tienda - Registro</title>
</head>
<body>
    <h1>Registro de cliente</h1>

    <?php require __DIR__ . '/mensajes.php'; ?>

    <form action="grabarRegistro.php" method="post">
        <p>Usuario: <input type="text" name="nombre" maxlength="50" required></p>
        <p>Contraseña: <input type="password" name="pass" required></p>
        <p>Repite la contraseña: <input type="password" name="pass2" required></p>
        <p>
            <input type="submit" value="Registrarme">
            <a href="login.php">Volver</a>
        </p>
    </form>
</body>
</html>
