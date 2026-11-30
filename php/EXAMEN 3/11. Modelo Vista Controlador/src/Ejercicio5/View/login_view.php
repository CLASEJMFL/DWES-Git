<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tienda - Acceso</title>
</head>
<body>
    <h1>Tienda de productos</h1>
    <h2>Iniciar sesión</h2>

    <?php require __DIR__ . '/mensajes.php'; ?>

    <form action="validarLogin.php" method="post">
        <p>Usuario: <input type="text" name="nombre" required autofocus></p>
        <p>Contraseña: <input type="password" name="pass" required></p>
        <p><input type="submit" value="Entrar"></p>
    </form>

    <p>¿No tienes cuenta? <a href="registro.php">Regístrate como cliente</a></p>
</body>
</html>
