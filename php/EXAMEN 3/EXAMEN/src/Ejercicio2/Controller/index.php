<?php
require_once __DIR__ . "/../Model/Alumno.php";

// Obtenemos todos los alumnos de la base de datos.
$data = [
    "alumnos" => Alumno::getAlumnos()
];

// Cargamos la vista y le pasamos los datos.
require_once __DIR__ . "/../View/listado_view.php";