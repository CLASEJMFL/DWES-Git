<?php
require_once __DIR__ . '/../config.php';
try {
    $db = conectar('acceso');
    // La página usa GET solo para elegir la página del listado; las operaciones y formularios usan POST.
    $pagina = max(1, (int)($_GET['pagina'] ?? 1));
    $limite = 10;
    $desplazamiento = ($pagina - 1) * $limite;
    $stmt = $db->prepare('SELECT id,nombre,calificacion FROM alumno ORDER BY id LIMIT :limite OFFSET :offset');
    $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $desplazamiento, PDO::PARAM_INT);
    $stmt->execute();
    $alumnos = $stmt->fetchAll();
    $total = (int)$db->query('SELECT COUNT(*) FROM alumno')->fetchColumn();
} catch (Throwable $e) {
    $error = $e->getMessage();
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>CRUD alumnos</title>
</head>

<body>
    <h1>Ejercicio 1 — Alumnos</h1>
    <p>El listado usa LIMIT 10. La página se selecciona con GET; altas, cambios y borrados se envían por POST.</p>
    <?php if (isset($error)): ?><p><?= htmlspecialchars($error) ?></p><?php else: ?>
        <table border="1" cellpadding="5">
            <tr>
                <th>ID</th>
                <th>Alumno</th>
                <th>Calificación</th>
                <th>Acciones</th>
            </tr>
            <?php foreach ($alumnos as $a): ?>
                <tr>
                    <td><?= (int)$a['id'] ?></td>
                    <td><?= htmlspecialchars($a['nombre']) ?></td>
                    <td><?= htmlspecialchars($a['calificacion']) ?></td>
                    <td>
                        <form method="post" action="accion.php" style="display:inline">
                            <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                            <input type="hidden" name="nombre" value="<?= htmlspecialchars($a['nombre'], ENT_QUOTES) ?>">
                            <input type="hidden" name="calificacion" value="<?= htmlspecialchars($a['calificacion'], ENT_QUOTES) ?>">
                            <button name="accion" value="editar">Editar</button>
                            <button name="accion" value="borrar" onclick="return confirm('¿Borrar este alumno?')">Borrar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <p>Registros: <?= $total ?> · Página <?= $pagina ?> · <a href="?pagina=<?= $pagina + 1 ?>">Siguiente página</a></p>
    <?php endif; ?>
    <h2>Alta de alumno</h2>
    <form method="post" action="accion.php">
        <input type="hidden" name="accion" value="alta">
        <label>Nombre <input name="nombre" required maxlength="80"></label>
        <label>Calificación <input name="calificacion" type="number" min="0" max="10" step=".01" required></label>
        <button>Insertar</button>
    </form>
    <h2>Importar CSV a la tabla</h2>
    <p>El CSV debe tener las columnas nombre,calificacion. El ejemplo contiene diez filas.</p>
    <form method="post" action="importar.php" enctype="multipart/form-data">
        <input type="file" name="csv" accept=".csv,text/csv" required><button>Importar CSV</button>
    </form>
    <p><a href="exportar_json.php">Ver alumnos como JSON</a> · <a href="csv_formulario.php">Ver formulario cargado desde CSV</a></p>
    <p><a href="../index.php">Volver</a></p>
</body>

</html>