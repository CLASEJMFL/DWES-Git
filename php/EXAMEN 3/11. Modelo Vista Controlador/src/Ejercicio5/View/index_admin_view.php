<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administración de la tienda</title>
</head>
<body>
    <h1>Administración de productos</h1>
    <p>Sesión iniciada como <b><?= htmlspecialchars($data['usuario'], ENT_QUOTES, 'UTF-8') ?></b> (admin)
       - <a href="logout.php">Cerrar sesión</a></p>

    <?php require __DIR__ . '/mensajes.php'; ?>

    <p><a href="nuevoProducto.php"><button type="button">Añadir producto</button></a></p>

    <?php if (empty($data['productos'])): ?>
        <p>No hay productos.</p>
    <?php else: ?>
        <table border="1" cellpadding="10">
            <tr><th>Código</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Añadir stock</th><th>Eliminar</th></tr>
            <?php foreach ($data['productos'] as $producto): ?>
                <tr>
                    <td><?= (int)$producto->getCodigo() ?></td>
                    <td><?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format((float)$producto->getPrecio(), 2, ',', '.') ?> €</td>
                    <td><?= (int)$producto->getStock() ?></td>
                    <td>
                        <form action="reponerStock.php" method="post">
                            <input type="hidden" name="codigo" value="<?= (int)$producto->getCodigo() ?>">
                            <input type="number" name="cantidad" min="1" value="1" style="width:70px">
                            <input type="submit" value="Añadir">
                        </form>
                    </td>
                    <td>
                        <a href="borrarProducto.php?codigo=<?= (int)$producto->getCodigo() ?>"
                           onclick="return confirm('¿Eliminar el producto?')"><button type="button">Eliminar</button></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
