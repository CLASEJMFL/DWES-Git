<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');
function respuesta(int $estado, string $mensaje, mixed $datos=null): never {
    http_response_code($estado);
    echo json_encode(['codigo'=>$estado,'mensaje'=>$mensaje,'datos'=>$datos], JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);
    exit;
}
try {
    $db=conectar('servicios');
    $metodo=$_SERVER['REQUEST_METHOD'];
    // GET y POST pueden obtener parámetros de $_REQUEST; PUT y DELETE leen el cuerpo HTTP.
    if ($metodo==='GET') {
        if (isset($_GET['externa'])) {
            $url=filter_var($_GET['externa'], FILTER_VALIDATE_URL);
            if (!$url || parse_url($url, PHP_URL_SCHEME)!=='https' || parse_url($url, PHP_URL_HOST)!=='iespoligonosur.com') respuesta(400,'URL no válida.');
            $context=stream_context_create(['http'=>['timeout'=>5,'ignore_errors'=>true]]);
            $contenido=@file_get_contents($url,false,$context);
            if ($contenido===false) respuesta(502,'No se pudo acceder a iespoligonosur.com.');
            respuesta(200,'Acceso correcto.',$contenido);
        }
        $parametros = $_REQUEST;
        if (isset($parametros['categoria'])) {
            $q=$db->prepare('SELECT * FROM producto WHERE categoria LIKE ? ORDER BY id');
            $q->execute(['%'.$parametros['categoria'].'%']);
        } elseif (isset($parametros['proveedor'])) {
            $q=$db->prepare('SELECT * FROM producto WHERE proveedor LIKE ? ORDER BY id');
            $q->execute(['%'.$parametros['proveedor'].'%']);
        } elseif (isset($parametros['id'])) {
            $q=$db->prepare('SELECT * FROM producto WHERE id=?');
            $q->execute([(int)$parametros['id']]);
        } else {
            $q=$db->query('SELECT * FROM producto ORDER BY id');
        }
        $productos=$q->fetchAll();
        if (isset($parametros['id']) && !$productos) respuesta(404,'Producto no encontrado.');
        if (!$productos) respuesta(404,'No se han encontrado productos.');
        respuesta(200,'Productos obtenidos correctamente.',$productos);
    }
    if ($metodo==='POST') {
        // En POST se aceptan campos de formulario (Postman form-data/x-www-form-urlencoded) o JSON.
        $entrada=$_REQUEST;
        if (!$entrada) { $json=json_decode(file_get_contents('php://input'),true); $entrada=is_array($json)?$json:[]; }
        foreach (['nombre','precio','categoria','proveedor'] as $campo) {
            if (!isset($entrada[$campo]) || trim((string)$entrada[$campo])==='') respuesta(400,"Falta el campo {$campo}.");
        }
        $q=$db->prepare('INSERT INTO producto(nombre,precio,imagen_url,categoria,proveedor) VALUES(?,?,?,?,?)');
        $q->execute([$entrada['nombre'],(float)$entrada['precio'],$entrada['imagen_url']??'', $entrada['categoria'],$entrada['proveedor']]);
        respuesta(200,'Se ha dado de alta el producto.',['id'=>(int)$db->lastInsertId()]);
    }
    if ($metodo==='PUT') {
        // PUT no rellena $_POST; por eso se decodifica el contenido bruto de la petición.
        $entrada=json_decode(file_get_contents('php://input'),true) ?? [];
        $id=(int)($entrada['id']??$_GET['id']??0);
        if ($id<=0) respuesta(400,'Indica un id válido.');
        $q=$db->prepare('SELECT id FROM producto WHERE id=?'); $q->execute([$id]);
        if (!$q->fetch()) respuesta(404,'No se puede actualizar: producto no encontrado.');
        $campos=['nombre'=>$entrada['nombre']??null,'precio'=>$entrada['precio']??null,
                 'imagen_url'=>$entrada['imagen_url']??null,'categoria'=>$entrada['categoria']??null,
                 'proveedor'=>$entrada['proveedor']??null];
        $actual=$db->prepare('SELECT * FROM producto WHERE id=?'); $actual->execute([$id]); $anterior=$actual->fetch();
        foreach ($campos as $k=>$v) if ($v===null) $campos[$k]=$anterior[$k];
        $q=$db->prepare('UPDATE producto SET nombre=?,precio=?,imagen_url=?,categoria=?,proveedor=? WHERE id=?');
        $q->execute([$campos['nombre'],$campos['precio'],$campos['imagen_url'],$campos['categoria'],$campos['proveedor'],$id]);
        respuesta(200,'Producto actualizado correctamente.',['id'=>$id]);
    }
    if ($metodo==='DELETE') {
        // DELETE también recibe el id en el cuerpo JSON o como parámetro de URL.
        $entrada=json_decode(file_get_contents('php://input'),true) ?? [];
        $id=(int)($entrada['id']??$_GET['id']??0);
        if ($id<=0) respuesta(400,'Indica un id válido.');
        $q=$db->prepare('DELETE FROM producto WHERE id=?'); $q->execute([$id]);
        if (!$q->rowCount()) respuesta(404,'Producto no encontrado; no se ha borrado.');
        respuesta(200,'Se ha borrado correctamente.',['id'=>$id]);
    }
    header('Allow: GET, POST, PUT, DELETE');
    respuesta(405,'Método HTTP no permitido.');
} catch (Throwable $e) {
    respuesta(500,'Error interno del servidor.');
}
