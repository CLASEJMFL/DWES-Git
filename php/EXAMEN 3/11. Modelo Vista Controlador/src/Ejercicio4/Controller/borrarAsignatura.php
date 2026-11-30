<?php
session_start();
require_once __DIR__ . '/../Model/Asignatura.php';

$codigo = filter_input(INPUT_GET, 'codigo', FILTER_VALIDATE_INT);
if ($codigo) {
    $asignatura = new Asignatura($codigo);
    $asignatura->delete();
    $_SESSION['mensaje'] = 'Asignatura eliminada.';
}
header('Location: asignaturas.php');
exit;
