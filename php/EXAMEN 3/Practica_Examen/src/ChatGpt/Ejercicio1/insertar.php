<?php
require_once __DIR__ . '/../../conexion.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido');
}
$nombre = trim($_POST['nombre'] ?? '');
$nota = filter_input(INPUT_POST, 'calificacion', FILTER_VALIDATE_FLOAT);
if ($nombre === '' || $nota === false || $nota === null || $nota < 0 || $nota > 10) {
    http_response_code(400);
    exit('Datos incorrectos');
}
$stmt = $CONEXION->prepare('INSERT INTO alumnos(nombre,calificacion) VALUES(?,?)');
$stmt->execute([$nombre, $nota]);
header('Location: listar.php?limite=10');
exit;
