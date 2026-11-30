<?php
require_once __DIR__ . '/../../conexion.php';
$rows = $CONEXION->query('SELECT id,nombre,calificacion FROM alumnos ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="alumnos.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['id', 'nombre', 'calificacion']);
foreach ($rows as $r) fputcsv($out, $r);
fclose($out);
