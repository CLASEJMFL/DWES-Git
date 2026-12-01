<?php
// Se simula un cliente REST desde PHP: formulario -> JSON -> verbo HTTP.
$metodo=$_POST['metodo']??'POST'; unset($_POST['metodo']);
$url='http://127.0.0.1/Ejercicio3/alumnos_api.php';
$ctx=stream_context_create(['http'=>['method'=>$metodo,'header'=>"Content-Type: application/json\r\n",
    'content'=>json_encode($_POST),'ignore_errors'=>true]]);
$respuesta=@file_get_contents($url,false,$ctx);
if ($respuesta===false) { http_response_code(502); exit('No se pudo contactar con la API.'); }
header('Content-Type: application/json; charset=utf-8');
echo '<pre>'.htmlspecialchars($respuesta).'</pre><p><a href="alumnos_cliente.php">Volver al cliente</a></p>';
