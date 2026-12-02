<?php
require_once __DIR__ . "/../Model/Alumno.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $alumno = Alumno::getAlumnoById((int)($_POST["id"] ?? 0));
    if ($alumno) $alumno->delete();
}
header("Location: index.php");
exit;
