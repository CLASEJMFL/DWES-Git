<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tienda de productos</title>
</head>
<body>
    <h1>Catálogo de productos</h1>

    <?php if (isset($_SESSION['error'])): ?>
        <p style="color:red"><?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <p><a href="verCarrito.php">Ver carrito</a></p>

    <?php if (empty($data['productos'])): ?>
        <p>No hay productos disponibles.</p>
    <?php else: ?>
        <table border="1" cellpadding="10">
            <tr><th>Código</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Acción</th></tr>
            <?php foreach ($data['productos'] as $producto): ?>
                <tr>
                    <td><?= htmlspecialchars((string)$producto->getCodigo(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format((float)$producto->getPrecio(), 2, ',', '.') ?> €</td>
                    <td><?= (int)$producto->getStock() ?></td>
                    <td>
                        <?php if ($producto->getStock() > 0): ?>
                            <a href="anadirCarrito.php?codigo=<?= (int)$producto->getCodigo() ?>">Añadir al carrito</a>
                        <?php else: ?>
                            Sin existencias
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
