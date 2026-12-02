<?php
require_once __DIR__ . "/../Model/Alumno.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $alumno = new Alumno(null, trim($_POST["nombre"] ?? ""), (float)($_POST["nota"] ?? 0), trim($_POST["modulo"] ?? ""), trim($_POST["grupo"] ?? "A"));
    if ($alumno->getNombre() !== "" && $alumno->getNota() >= 0 && $alumno->getNota() <= 10) $alumno->insert();
}
header("Location: index.php");
exit;
