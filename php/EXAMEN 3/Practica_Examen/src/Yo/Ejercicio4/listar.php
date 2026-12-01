<?php

require_once __DIR__ . '/../../conexion.php';

$limite = isset($_GET['limite']) ? (int) $_GET['limite'] : 10;

if ($limite < 1 || $limite > 10) {
    $limite = 10;
}

$sql = "SELECT * FROM clientes LIMIT :limite";

$consulta = $CONEXION->prepare($sql);

$consulta->bindValue(':limite', $limite, PDO::PARAM_INT);

$consulta->execute();

$clientes = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Listado de clientes</title>
</head>

<body>

    <h1>Listado de clientes</h1>

    <form action="" method="GET">

        <label>¿Cuántos clientes quieres mostrar?</label>

        <input type="number" name="limite"
            min="1" max="10"
            value="<?= $limite ?>">

        <button type="submit">Mostrar</button>

    </form>

    <br>

    <table border="1">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Productos comprados</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($clientes as $cliente): ?>

                <tr>

                    <td><?= htmlspecialchars($cliente['id']) ?></td>

                    <td><?= htmlspecialchars($cliente['nombre']) ?></td>

                    <td><?= htmlspecialchars($cliente['apellidos']) ?></td>

                    <td><?= htmlspecialchars($cliente['productos_comprados']) ?></td>

                    <td>
                        <a href="editar.php?id=<?= $cliente['id'] ?>">
                            Editar
                        </a>

                        |

                        <a href="eliminar.php?id=<?= $cliente['id'] ?>"
                            onclick="return confirm('¿Eliminar este cliente?')">
                            Eliminar
                        </a>
                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

    <br>

    <a href="index.php">Volver al menú</a>

</body>

</html>