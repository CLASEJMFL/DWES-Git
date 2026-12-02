<?php
require_once "../conexion.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}
$id = (int)($_POST["id"] ?? 0);
$nombre = trim($_POST["nombre"] ?? "");
$nota = filter_var($_POST["nota"] ?? null, FILTER_VALIDATE_FLOAT);
$modulo = trim($_POST["modulo"] ?? "");
$grupo = trim($_POST["grupo"] ?? "");
if ($id < 1 || $nombre === "" || $nota === false || $nota < 0 || $nota > 10 || $modulo === "" || !in_array($grupo, ["A", "B"], true)) die("Datos no válidos");
$stmt = $CONEXION->prepare("UPDATE alumnos SET nombre=:nombre, nota=:nota, modulo=:modulo, grupo=:grupo WHERE id=:id");
$stmt->execute([":nombre" => $nombre, ":nota" => $nota, ":modulo" => $modulo, ":grupo" => $grupo, ":id" => $id]);
header("Location: index.php");
exit;
