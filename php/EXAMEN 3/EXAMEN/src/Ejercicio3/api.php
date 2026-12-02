<?php
require_once "AlmacenJSON.php";
header("Content-Type: application/json; charset=utf-8");
$almacen=new AlmacenJSON(); $metodo=$_SERVER["REQUEST_METHOD"];
if($metodo==="GET"){echo json_encode($almacen->todos(),JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE);exit;}
$parametros=[];
parse_str(file_get_contents("php://input"),$parametros);
if($metodo==="DELETE"){
    $indice=filter_var($parametros["indice"]??null,FILTER_VALIDATE_INT);
    if($indice===false || $indice===null || !$almacen->eliminar($indice)){http_response_code(404);echo json_encode(["mensaje"=>"Alumno no encontrado"]);exit;}
    echo json_encode(["mensaje"=>"Alumno eliminado"]);exit;
}
if($metodo==="PUT"){
    $indice=filter_var($parametros["indice"]??null,FILTER_VALIDATE_INT);
    $nombre=trim($parametros["nombre"]??""); $nota=filter_var($parametros["nota"]??null,FILTER_VALIDATE_FLOAT);
    $modulo=trim($parametros["modulo"]??""); $grupo=trim($parametros["grupo"]??"");
    if($indice===false || $indice===null || $nombre==="" || $nota===false || $nota<0 || $nota>10 || !in_array($grupo,["A","B"],true) || !in_array($modulo,["PHP","Java","HTML","CSS"],true)){
        http_response_code(400);echo json_encode(["mensaje"=>"Datos no válidos"]);exit;
    }
    $alumno=new Alumno($nombre,(float)$nota,$modulo,$grupo);
    if(!$almacen->actualizar($indice,$alumno)){http_response_code(404);echo json_encode(["mensaje"=>"Alumno no encontrado"]);exit;}
    echo json_encode(["mensaje"=>"Alumno actualizado"]);exit;
}
http_response_code(405); header("Allow: GET, POST, PUT, DELETE"); echo json_encode(["mensaje"=>"Método no permitido"]);
