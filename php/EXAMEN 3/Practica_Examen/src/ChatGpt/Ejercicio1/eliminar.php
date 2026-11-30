<?php
require_once __DIR__ . '/../../conexion.php';
$id = (int)($_GET['id'] ?? 0);
if ($id < 1) {
    http_response_code(400);
    exit('ID incorrecto');
}
$s = $CONEXION->prepare('DELETE FROM alumnos WHERE id=?');
$s->execute([$id]);
header('Location: listar.php?limite=10');
exit;
