<?php
require_once __DIR__ . "/../Model/Alumno.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $alumno = Alumno::getAlumnoById((int)($_POST["id"] ?? 0));
    if ($alumno) {
        $alumno->setNombre(trim($_POST["nombre"] ?? ""));
        $alumno->setNota((float)($_POST["nota"] ?? 0));
        $alumno->setModulo(trim($_POST["modulo"] ?? ""));
        $alumno->setGrupo(trim($_POST["grupo"] ?? "A"));
        if ($alumno->getNombre() !== "" && $alumno->getNota() >= 0 && $alumno->getNota() <= 10) $alumno->update();
    }
}
header("Location: index.php");
exit;
