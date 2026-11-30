<?php
session_start();
require_once __DIR__ . '/../Model/Alumno.php';

$matricula = trim($_POST['matricula'] ?? '');
$nombre = trim($_POST['nombre'] ?? '');
$apellidos = trim($_POST['apellidos'] ?? '');
$curso = trim($_POST['curso'] ?? '');

if ($matricula === '' || $nombre === '' || $apellidos === '' || $curso === '') {
    $_SESSION['error'] = 'Rellena todos los campos.';
    header('Location: nuevoAlumno.php');
    exit;
}

// La matrícula no puede repetirse
if (Alumno::getAlumnoById($matricula) !== null) {
    $_SESSION['error'] = 'Ya existe un alumno con la matrícula ' . $matricula . '.';
    header('Location: nuevoAlumno.php');
    exit;
}

$alumno = new Alumno($matricula, $nombre, $apellidos, $curso);
$alumno->insert();
$_SESSION['mensaje'] = 'Alumno añadido correctamente.';
header('Location: index.php');
exit;
