<?php
session_start();
require_once __DIR__ . '/../Model/Matricula.php';

$matricula = $_GET['matricula'] ?? '';
$codigo = filter_input(INPUT_GET, 'cod_asignatura', FILTER_VALIDATE_INT);

if ($matricula !== '' && $codigo) {
    $m = new Matricula($matricula, $codigo);
    $m->delete();
    $_SESSION['mensaje'] = 'Alumno desmatriculado.';
}
header('Location: detalles.php?matricula=' . urlencode($matricula));
exit;
