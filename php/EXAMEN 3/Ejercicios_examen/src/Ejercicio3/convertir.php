<?php
// Demuestra objeto -> CSV -> JSON con la misma colección de productos.
require_once __DIR__ . '/../config.php';
try {
    $db=conectar('servicios');
    $filas=$db->query('SELECT id,nombre,precio,categoria,proveedor FROM producto ORDER BY id')->fetchAll(PDO::FETCH_CLASS);
    $csv= fopen('php://temp','r+');
    fputcsv($csv,['id','nombre','precio','categoria','proveedor']);
    foreach ($filas as $producto) {
        // Cada fila se lee como objeto; sus propiedades se convierten en columnas CSV.
        fputcsv($csv,[$producto->id,$producto->nombre,$producto->precio,$producto->categoria,$producto->proveedor]);
    }
    rewind($csv); $contenido=stream_get_contents($csv); fclose($csv);
    if (($_GET['formato']??'json')==='csv') {
        header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename=productos.csv'); echo $contenido; exit;
    }
    // El CSV vuelve a leerse como registros y se codifica como JSON.
    $lineas=array_map('str_getcsv',preg_split('/\r\n|\n|\r/',$contenido,-1,PREG_SPLIT_NO_EMPTY));
    $cabecera=array_shift($lineas); $datos=[];
    foreach ($lineas as $linea) $datos[]=array_combine($cabecera,$linea);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($datos,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500); echo 'No se pudo convertir el archivo.';
}
