<?php
// El cliente traduce los campos del formulario a JSON y cambia el verbo HTTP real.
$metodo=$_POST['metodo']??'POST'; unset($_POST['metodo']);
$url='http://127.0.0.1/Ejercicio3/api.php';
$context=stream_context_create(['http'=>[
    'method'=>$metodo,
    'header'=>"Content-Type: application/json\r\n",
    'content'=>json_encode($_POST),
    'ignore_errors'=>true
]]);
$respuesta=@file_get_contents($url,false,$context);
if ($respuesta===false) { http_response_code(502); exit('No se pudo contactar con la API.'); }
header('Content-Type: application/json; charset=utf-8');
echo '<pre>'.htmlspecialchars($respuesta).'</pre><p><a href="cliente.php">Volver al cliente</a></p>';
