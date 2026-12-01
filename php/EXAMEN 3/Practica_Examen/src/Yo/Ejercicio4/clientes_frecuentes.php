<?php

require_once __DIR__ . '/../../conexion.php';

$sql = "SELECT * FROM clientes
        WHERE productos_comprados > 10";

$consulta = $CONEXION->prepare($sql);

$consulta->execute();

$clientes = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Clientes frecuentes</title>
</head>

<body>

    <h1>Clientes frecuentes</h1>

    <table border="1">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Productos comprados</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($clientes as $cliente): ?>

                <tr>

                    <td><?= htmlspecialchars($cliente['id']) ?></td>

                    <td><?= htmlspecialchars($cliente['nombre']) ?></td>

                    <td><?= htmlspecialchars($cliente['apellidos']) ?></td>

                    <td><?= htmlspecialchars($cliente['productos_comprados']) ?></td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

    <br>

    <a href="index.php">Volver al menú</a>

</body>

</html>