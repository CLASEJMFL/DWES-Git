<?php
session_start();
require_once __DIR__ . '/../Model/Asignatura.php';

$nombre = trim($_POST['nombre'] ?? '');
if ($nombre === '') {
    $_SESSION['error'] = 'El nombre de la asignatura no puede estar vacío.';
} else {
    $asignatura = new Asignatura(null, $nombre);
    $asignatura->insert();
    $_SESSION['mensaje'] = 'Asignatura añadida.';
}
header('Location: asignaturas.php');
exit;
