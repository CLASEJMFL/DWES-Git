<?php

require_once __DIR__ . '/../../conexion.php';

$sql = "SELECT * FROM clientes";

$consulta = $CONEXION->prepare($sql);

$consulta->execute();

$clientes = $consulta->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json; charset=utf-8');

$json = json_encode(
    $clientes,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);

echo $json;

exit;

?>