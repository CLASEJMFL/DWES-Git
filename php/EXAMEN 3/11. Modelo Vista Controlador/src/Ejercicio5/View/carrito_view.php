<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi carrito</title>
</head>
<body>
    <h1>Mi carrito de la compra</h1>

    <?php require __DIR__ . '/mensajes.php'; ?>

    <p><a href="index.php">Volver a la tienda</a> - <a href="logout.php">Cerrar sesión</a></p>

    <?php if (empty($data['lineas'])): ?>
        <p>El carrito está vacío.</p>
    <?php else: ?>
        <?php $total = 0; ?>
        <table border="1" cellpadding="10">
            <tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th>Quitar</th></tr>
            <?php foreach ($data['lineas'] as $linea): ?>
                <?php
                    $producto = $linea['producto'];
                    $cantidad = $linea['cantidad'];
                    $subtotal = (float)$producto->getPrecio() * $cantidad;
                    $total += $subtotal;
                ?>
                <tr>
                    <td><?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format((float)$producto->getPrecio(), 2, ',', '.') ?> €</td>
                    <td><?= $cantidad ?></td>
                    <td><?= number_format($subtotal, 2, ',', '.') ?> €</td>
                    <td><a href="quitarCarrito.php?codigo=<?= (int)$producto->getCodigo() ?>">Quitar 1 unidad</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <h3>Total: <?= number_format($total, 2, ',', '.') ?> €</h3>
        <p><a href="comprar.php">Comprar</a></p>
        <p><a href="borrarCarrito.php" onclick="return confirm('¿Quieres vaciar el carrito?')">Vaciar carrito</a></p>
    <?php endif; ?>
</body>
</html>
