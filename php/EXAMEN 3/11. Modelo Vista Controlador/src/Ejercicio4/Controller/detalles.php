<?php
session_start();
require_once __DIR__ . '/../Model/Alumno.php';
require_once __DIR__ . '/../Model/Asignatura.php';

$matricula = $_GET['matricula'] ?? '';
$alumno = Alumno::getAlumnoById($matricula);

if ($alumno === null) {
    $_SESSION['error'] = 'El alumno no existe.';
    header('Location: index.php');
    exit;
}

$data = [
    'alumno' => $alumno,
    'matriculadas' => Asignatura::getAsignaturasDeAlumno($matricula),
    'disponibles' => Asignatura::getAsignaturasDisponibles($matricula)
];

require __DIR__ . '/../View/detalles_view.php';
