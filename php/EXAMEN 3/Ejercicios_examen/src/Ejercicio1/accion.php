<?php
require_once __DIR__ . '/../config.php';
try {
    $db = conectar('acceso');
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'alta') {
        $nombre = trim($_POST['nombre'] ?? '');
        $nota = filter_var($_POST['calificacion'] ?? null, FILTER_VALIDATE_FLOAT);
        if ($nombre === '' || $nota === false || $nota < 0 || $nota > 10) {
            throw new InvalidArgumentException('Nombre o calificación no válidos.');
        }
        $q = $db->prepare('INSERT INTO alumno(nombre,calificacion) VALUES(:n,:c)');
        $q->execute([':n'=>$nombre, ':c'=>$nota]);
    } elseif ($accion === 'editar') {
        // En esta pantalla el botón editar abre el formulario con los datos actuales.
        header('Location: editar.php?id=' . (int)($_POST['id'] ?? 0)); exit;
    } elseif ($accion === 'actualizar') {
        $q = $db->prepare('UPDATE alumno SET nombre=:n, calificacion=:c WHERE id=:id');
        $q->execute([':n'=>trim($_POST['nombre'] ?? ''), ':c'=>(float)($_POST['calificacion'] ?? -1), ':id'=>(int)($_POST['id'] ?? 0)]);
    } elseif ($accion === 'borrar') {
        $q = $db->prepare('DELETE FROM alumno WHERE id=:id');
        $q->execute([':id'=>(int)($_POST['id'] ?? 0)]);
    } else {
        throw new InvalidArgumentException('Acción desconocida.');
    }
    header('Location: index.php'); exit;
} catch (Throwable $e) {
    http_response_code(400);
    echo 'Error: ' . htmlspecialchars($e->getMessage());
}
