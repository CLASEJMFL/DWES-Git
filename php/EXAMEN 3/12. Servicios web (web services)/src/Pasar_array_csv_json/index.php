
<?php

// 1. ARRAY → CSV

$array = [
    ['nombre', 'edad', 'ciudad'],
    ['Juan', 25, 'Sevilla'],
    ['Ana', 30, 'Madrid'],
    ['Pedro', 28, 'Málaga']
];

$fp = fopen('datos.csv', 'w');

foreach ($array as $fila) {
    fputcsv($fp, $fila, ';');
}

fclose($fp);


// 2. CSV → ARRAY

$array = [];

$fp = fopen('datos.csv', 'r');

while (($fila = fgetcsv($fp, 0, ';')) !== false) {
    $array[] = $fila;
}

fclose($fp);

print_r($array);


// 3. CSV → JSON

$fp = fopen('datos.csv', 'r');

$cabeceras = fgetcsv($fp, 0, ';');

$resultado = [];

while (($fila = fgetcsv($fp, 0, ';')) !== false) {
    $resultado[] = array_combine($cabeceras, $fila);
}

fclose($fp);

$json = json_encode(
    $resultado,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);

// Guardar JSON en archivo
file_put_contents('datos.json', $json);

echo $json;


// 4. JSON → ARRAY

$json = file_get_contents(__DIR__ . '/datos.json');

$array = json_decode($json, true);

print_r($array);

?>
