<?php
require_once __DIR__ . '/Controller/PizzaController.php';
$c=new PizzaController();
$accion=$_POST['accion'] ?? $_GET['accion'] ?? '';
if ($accion==='guardar') $c->guardar();
elseif ($accion==='borrar') $c->borrar();
elseif ($accion==='editar') $c->editar();
else { http_response_code(400); echo 'Acción no válida.'; }
