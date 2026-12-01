<?php

require_once __DIR__ . '/../../conexion.php';

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT) || $_GET['id'] < 1) {
    die("ID no válido");
}

$id = (int) $_GET['id'];

$sql = "DELETE FROM clientes WHERE id = :id";

$consulta = $CONEXION->prepare($sql);

$consulta->execute([
    ':id' => $id
]);

header("Location: listar.php");
exit;

?>