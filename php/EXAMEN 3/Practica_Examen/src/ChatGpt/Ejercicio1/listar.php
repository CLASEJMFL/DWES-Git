<?php
require_once __DIR__ . '/../../conexion.php';
$limite = filter_input(INPUT_GET, 'limite', FILTER_VALIDATE_INT);
if ($limite === false || $limite === null) $limite = 10;
$limite = max(1, min(10, $limite));
$stmt = $CONEXION->query('SELECT id,nombre,calificacion FROM alumnos ORDER BY id LIMIT ' . $limite);
$alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="es">
<meta charset="utf-8">
<title>Listado</title>

<body>
    <h1>Alumnos (máximo <?= $limite ?>)</h1>
    <form method="get"><label>Límite <input type="number" name="limite" min="1" max="10" value="<?= $limite ?>"></label><button>Consultar</button></form>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Nota</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($alumnos as $a): ?><tr>
                <td><?= (int)$a['id'] ?></td>
                <td><?= htmlspecialchars($a['nombre']) ?></td>
                <td><?= htmlspecialchars($a['calificacion']) ?></td>
                <td><a href="editar.php?id=<?= (int)$a['id'] ?>">Editar</a> | <a href="eliminar.php?id=<?= (int)$a['id'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a></td>
            </tr><?php endforeach; ?>
    </table>
    <p><a href="exportar_csv.php">Exportar CSV</a> | <a href="exportar_json.php">Ver JSON</a> | <a href="index.php">Alta</a></p>
</body>

</html>