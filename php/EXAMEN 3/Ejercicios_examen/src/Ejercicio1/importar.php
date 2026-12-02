<?php
require_once __DIR__ . '/../config.php';
try {
    if (!isset($_FILES['csv']) || $_FILES['csv']['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('No se ha recibido el CSV.');
    $db = conectar('acceso');
    $db->beginTransaction();
    $f = fopen($_FILES['csv']['tmp_name'], 'r');
    if (!$f) throw new RuntimeException('No se puede leer el archivo.');
    $insert = $db->prepare('INSERT INTO alumno(nombre,calificacion) VALUES(?,?)');
    $primera = true;
    while (($fila = fgetcsv($f)) !== false) {
        if ($primera && strtolower(trim($fila[0] ?? '')) === 'nombre') {
            $primera = false;
            continue;
        }
        $primera = false;
        if (count($fila) < 2 || trim($fila[0]) === '' || !is_numeric($fila[1])) continue;
        $insert->execute([trim($fila[0]), (float)$fila[1]]);
    }
    fclose($f);
    $db->commit();
    header('Location: index.php');
    exit;
} catch (Throwable $e) {
    if (isset($db) && $db->inTransaction()) $db->rollBack();
    http_response_code(400);
    echo 'Error al importar: ' . htmlspecialchars($e->getMessage());
}
