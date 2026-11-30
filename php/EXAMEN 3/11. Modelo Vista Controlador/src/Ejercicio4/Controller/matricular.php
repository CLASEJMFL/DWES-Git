<?php
session_start();
require_once __DIR__ . '/../Model/Matricula.php';

$matricula = $_POST['matricula'] ?? '';
$codigo = filter_input(INPUT_POST, 'cod_asignatura', FILTER_VALIDATE_INT);

if ($matricula !== '' && $codigo) {
    $m = new Matricula($matricula, $codigo);
    $m->insert();
    $_SESSION['mensaje'] = 'Alumno matriculado.';
}
header('Location: detalles.php?matricula=' . urlencode($matricula));
exit;
