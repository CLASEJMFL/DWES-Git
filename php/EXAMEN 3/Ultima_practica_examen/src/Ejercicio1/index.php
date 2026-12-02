<?php
require_once "../conexion.php";
$pagina = max(1, (int)($_GET["pagina"] ?? 1));
$porPagina = 10;
$offset = ($pagina - 1) * $porPagina;
$total = (int)$CONEXION->query("SELECT COUNT(*) FROM alumnos")->fetchColumn();
$stmt = $CONEXION->prepare("SELECT * FROM alumnos ORDER BY id LIMIT :limite OFFSET :offset");
$stmt->bindValue(":limite", $porPagina, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
$stmt->execute();
$alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);
$modulos = $CONEXION->query("SELECT DISTINCT modulo FROM alumnos ORDER BY modulo")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ejercicio 1 - CRUD</title>
    
</head>

<body>
    <h1>Ejercicio 1: acceso a base de datos y CRUD</h1>
    <p><a href="../index.php">← Menú principal</a></p>
    <div class="panel">
        <h2>Insertar alumno</h2>
        <form action="guardar.php" method="POST">
            Nombre <input name="nombre" maxlength="100" required>
            Nota <input name="nota" type="number" min="0" max="10" step="0.01" required>
            Módulo <select name="modulo">
                <option>PHP</option>
                <option>Java</option>
                <option>HTML</option>
                <option>CSS</option>
                <option>DAW</option>
            </select>
            Grupo <select name="grupo">
                <option>A</option>
                <option>B</option>
            </select>
            <button type="submit">Insertar</button>
        </form>
    </div>
    <div class="panel">
        <h2>Consulta por módulo y grupo</h2>
        <form action="buscar.php" method="GET">
            Módulo <select name="modulo"><?php foreach ($modulos as $m): ?><option value="<?= htmlspecialchars($m) ?>"><?= htmlspecialchars($m) ?></option><?php endforeach; ?></select>
            Grupo <select name="grupo">
                <option value="">Todos</option>
                <option>A</option>
                <option>B</option>
            </select>
            <button>Buscar (GET)</button>
        </form>
        <p><a href="buscar.php?nota_minima=5">Ver alumnos con nota igual o superior a 5 (GET)</a></p>
    </div>
    <h2>Listado de alumnos (10 por página)</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Nota</th>
            <th>Módulo</th>
            <th>Grupo</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($alumnos as $a): ?><tr>
                <td><?= (int)$a["id"] ?></td>
                <td><?= htmlspecialchars($a["nombre"]) ?></td>
                <td><?= htmlspecialchars($a["nota"]) ?></td>
                <td><?= htmlspecialchars($a["modulo"]) ?></td>
                <td><?= htmlspecialchars($a["grupo"]) ?></td>
                <td><a href="editar.php?id=<?= (int)$a["id"] ?>">Editar</a>
                    <form class="inline" action="borrar.php" method="POST" onsubmit="return confirm('¿Eliminar este alumno?')"><input type="hidden" name="id" value="<?= (int)$a["id"] ?>"><button>Eliminar</button></form>
                </td>
            </tr><?php endforeach; ?>
    </table>
    <p>Página <?= $pagina ?> de <?= max(1, (int)ceil($total / $porPagina)) ?> — Total: <?= $total ?> alumnos</p>
    <?php if ($pagina > 1): ?><a href="?pagina=<?= $pagina - 1 ?>">← Anterior</a><?php endif; ?>
    <?php if ($offset + $porPagina < $total): ?><a href="?pagina=<?= $pagina + 1 ?>">Siguiente →</a><?php endif; ?>
</body>

</html>