<?php
require_once "AlmacenJSON.php";
if($_SERVER["REQUEST_METHOD"]!=="POST"){header("Location: index.php");exit;}
$nombre=trim($_REQUEST["nombre"]??""); $nota=filter_var($_REQUEST["nota"]??null,FILTER_VALIDATE_FLOAT);
$modulo=trim($_REQUEST["modulo"]??""); $grupo=trim($_REQUEST["grupo"]??"");
if($nombre==="" || $nota===false || $nota<0 || $nota>10 || !in_array($grupo,["A","B"],true) || !in_array($modulo,["PHP","Java","HTML","CSS"],true)) die("Datos no válidos");
$alumno=new Alumno($nombre,(float)$nota,$modulo,$grupo);
$almacen=new AlmacenJSON(); $almacen->insertar($alumno);
header("Location: index.php");exit;
