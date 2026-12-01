<?php
require_once __DIR__ . '/../../conexion.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $nota = filter_input(INPUT_POST, 'calificacion', FILTER_VALIDATE_FLOAT);
    if ($nombre !== '' && $nota !== false && $nota !== null && $nota >= 0 && $nota <= 10) {
        $stmt = $CONEXION->prepare('INSERT INTO alumnos (nombre, calificacion) VALUES (?, ?)');
        $stmt->execute([$nombre, $nota]);
        header('Location: listar.php?limite=10');
        exit;
    }
    $error = 'Introduce un nombre y una nota entre 0 y 10.';
}
?>
<!doctype html>
<html lang="es">
<meta charset="utf-8">
<title>Alumnos</title>

<body>
    <h1>Alta de alumno</h1><?php if (isset($error)) echo '<p>' . htmlspecialchars($error) . '</p>'; ?>
    <form method="post">
        <label>Nombre <input name="nombre" required></label>
        <label>Calificación <input type="number" name="calificacion" min="0" max="10" step="0.01" required></label>
        <button>Insertar</button>
    </form>
    <p><a href="listar.php?limite=10">Ver alumnos</a></p>
</body>

</html>