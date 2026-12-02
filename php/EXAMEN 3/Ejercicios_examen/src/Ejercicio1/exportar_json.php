<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');
try {
    $db = conectar('acceso');
    // fetchAll obtiene un array; json_encode lo serializa para que lo consuma otra aplicación.
    echo json_encode($db->query('SELECT id,nombre,calificacion FROM alumno ORDER BY id')->fetchAll(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'No se pudo generar el JSON']);
}
