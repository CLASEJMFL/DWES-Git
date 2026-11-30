<?php
session_start();
require_once __DIR__ . '/../Model/Alumno.php';

$data = [
    'alumnos' => Alumno::getAlumnos()
];

require __DIR__ . '/../View/index_view.php';
