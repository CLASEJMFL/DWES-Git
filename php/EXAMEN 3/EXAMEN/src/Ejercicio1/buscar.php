<?php
require_once "../conexion.php";
$sql = "SELECT * FROM alumnos WHERE 1=1";
$params = [];
if (isset($_GET["modulo"]) && $_GET["modulo"] !== "") {
    $sql .= " AND modulo=:modulo";
    $params[":modulo"] = $_GET["modulo"];
}
if (isset($_GET["grupo"]) && $_GET["grupo"] !== "") {
    $sql .= " AND grupo=:grupo";
    $params[":grupo"] = $_GET["grupo"];
}
if (isset($_GET["nota_minima"]) && is_numeric($_GET["nota_minima"])) {
    $sql .= " AND nota>=:nota";
    $params[":nota"] = (float)$_GET["nota_minima"];
}

$sql .= " ORDER BY nota DESC";
$stmt = $CONEXION->prepare($sql);
$stmt->execute($params);
$alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Resultados</title>
</head>

<body>
    <h1>Resultados de búsqueda</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Nota</th>
            <th>Módulo</th>
            <th>Grupo</th>
        </tr>
        <?php foreach ($alumnos as $a): ?><tr>
                <td><?= (int)$a["id"] ?></td>
                <td><?= htmlspecialchars($a["nombre"]) ?></td>
                <td><?= htmlspecialchars($a["nota"]) ?></td>
                <td><?= htmlspecialchars($a["modulo"]) ?></td>
                <td><?= htmlspecialchars($a["grupo"]) ?></td>
            </tr><?php endforeach; ?>
    </table>
    <p>Registros encontrados: <?= count($alumnos) ?></p><a href="index.php">Volver</a>
</body>

</html>