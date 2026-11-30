<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Añadir producto</title>
</head>
<body>
    <h1>Añadir producto</h1>

    <?php require __DIR__ . '/mensajes.php'; ?>

    <form action="grabarProducto.php" method="post">
        <p>Nombre: <input type="text" name="nombre" maxlength="100" required></p>
        <p>Precio (€): <input type="number" name="precio" step="0.01" min="0.01" required></p>
        <p>Stock inicial: <input type="number" name="stock" min="0" value="0" required></p>
        <p>
            <input type="submit" value="Guardar">
            <a href="index.php">Cancelar</a>
        </p>
    </form>
</body>
</html>
