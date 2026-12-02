<?php
require_once "../conexion.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}
$nombre = trim($_POST["nombre"] ?? "");
$nota = filter_var($_POST["nota"] ?? null, FILTER_VALIDATE_FLOAT);
$modulo = trim($_POST["modulo"] ?? "");
$grupo = trim($_POST["grupo"] ?? "");
if ($nombre === "" || $nota === false || $nota < 0 || $nota > 10 || $modulo === "" || !in_array($grupo, ["A", "B"], true)) {
    die("Datos no válidos. <a href='index.php'>Volver</a>");
}
$sql = "INSERT INTO alumnos (nombre, nota, modulo, grupo) VALUES (:nombre,:nota,:modulo,:grupo)";
$stmt = $CONEXION->prepare($sql);
$stmt->execute([":nombre" => $nombre, ":nota" => $nota, ":modulo" => $modulo, ":grupo" => $grupo]);
header("Location: index.php");
exit;
