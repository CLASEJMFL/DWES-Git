<?php

require_once __DIR__ . '/../../conexion.php';

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT) || $_GET['id'] < 1) {
    die("ID no válido");
}

$id = (int) $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);

    if ($nombre == '' || $apellidos == '') {
        die("Debes rellenar todos los campos");
    }

    $sql = "UPDATE clientes
            SET nombre = :nombre, apellidos = :apellidos
            WHERE id = :id";

    $consulta = $CONEXION->prepare($sql);

    $consulta->execute([
        ':nombre' => $nombre,
        ':apellidos' => $apellidos,
        ':id' => $id
    ]);

    header("Location: listar.php");
    exit;
}

$sql = "SELECT * FROM clientes WHERE id = :id";

$consulta = $CONEXION->prepare($sql);

$consulta->execute([
    ':id' => $id
]);

$cliente = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$cliente) {
    die("Cliente no encontrado");
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar cliente</title>
</head>

<body>

    <h1>Editar cliente</h1>

    <form action="" method="POST">

        <label>Nombre:</label>

        <input type="text" name="nombre"
            value="<?= htmlspecialchars($cliente['nombre']) ?>"
            required>

        <br><br>

        <label>Apellidos:</label>

        <input type="text" name="apellidos"
            value="<?= htmlspecialchars($cliente['apellidos']) ?>"
            required>

        <br><br>

        <button type="submit">Guardar cambios</button>

    </form>

    <br>

    <a href="listar.php">Volver</a>

</body>

</html>