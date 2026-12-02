<?php
// Ejemplo de transformación CSV -> array PHP -> formulario HTML.
$ruta = __DIR__ . '/alumnos.csv';
$filas = [];
if (($f = fopen($ruta, 'r')) !== false) {
    $cabecera = fgetcsv($f);
    while (($fila = fgetcsv($f)) !== false) $filas[] = ['nombre' => $fila[0] ?? '', 'calificacion' => $fila[1] ?? ''];
    fclose($f);
}
?>
<!doctype html>
<html lang="es">
<meta charset="utf-8">
<title>CSV a formulario</title>

<body>
    <h1>Datos leídos del CSV</h1>
    <form>
        <?php foreach ($filas as $i => $fila): ?>
            <fieldset>
                <legend>Fila <?= $i + 1 ?></legend>
                <label>Alumno <input value="<?= htmlspecialchars($fila['nombre'], ENT_QUOTES) ?>" readonly></label>
                <label>Calificación <input value="<?= htmlspecialchars($fila['calificacion'], ENT_QUOTES) ?>" readonly></label>
            </fieldset>
        <?php endforeach; ?>
    </form>
    <p><a href="index.php">Volver</a></p>
</body>

</html>