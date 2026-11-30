<?php
session_start();
require_once __DIR__ . '/../Model/Alumno.php';

$alumno = new Alumno($_GET['matricula'] ?? '');
$alumno->delete();
$_SESSION['mensaje'] = 'Alumno eliminado.';
header('Location: index.php');
exit;
