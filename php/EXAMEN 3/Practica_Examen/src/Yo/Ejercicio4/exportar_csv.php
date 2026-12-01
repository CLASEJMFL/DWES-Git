<?php

require_once __DIR__ . '/../../conexion.php';

$sql = "SELECT * FROM clientes";

$consulta = $CONEXION->prepare($sql);

$consulta->execute();

$clientes = $consulta->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=clientes.csv');

$archivo = fopen('php://output', 'w');

fputcsv($archivo, [
    'ID',
    'Nombre',
    'Apellidos',
    'Productos comprados'
], ';');

foreach ($clientes as $cliente) {

    fputcsv($archivo, [
        $cliente['id'],
        $cliente['nombre'],
        $cliente['apellidos'],
        $cliente['productos_comprados']
    ], ';');

}

fclose($archivo);

exit;

?>