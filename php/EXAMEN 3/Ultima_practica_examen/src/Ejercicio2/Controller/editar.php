<?php
require_once __DIR__ . "/../Model/Alumno.php";

// Comprobamos que se haya recibido el ID.
if (!isset($_GET["id"])) {
    http_response_code(404);
    exit("Error 404: Falta el ID del alumno");
}

// Buscamos el alumno en la base de datos.
$alumno = Alumno::getAlumnoById((int) $_GET["id"]);

// Comprobamos si existe.
if ($alumno === null) {
    http_response_code(404);
    exit("Error 404: Alumno no encontrado");
}

// Cargamos el formulario con los datos del alumno.
require_once __DIR__ . "/../View/formulario_view.php";