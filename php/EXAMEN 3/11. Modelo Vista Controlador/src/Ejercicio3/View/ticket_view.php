<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ticket de compra</title>
</head>
<body>
    <h1>Compra realizada correctamente</h1>
    <h2>Ticket de compra</h2>
    <pre><?= htmlspecialchars($data['ticket'], ENT_QUOTES, 'UTF-8') ?></pre>
    <p><a href="../tickets/<?= rawurlencode($data['archivoTicket']) ?>" target="_blank" rel="noopener">Abrir ticket guardado</a></p>
    <p><a href="index.php">Volver a la tienda</a></p>
</body>
</html>
