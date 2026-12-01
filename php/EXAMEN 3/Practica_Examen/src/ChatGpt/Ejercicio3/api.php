<?php
require_once __DIR__ . '/modelo/Producto.php';
header('Content-Type: application/json; charset=utf-8');
function respuesta(int $codigo, array $datos): never
{
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}
function objetoDesdeJson(): ?stdClass
{
    $raw = file_get_contents('php://input');
    $obj = json_decode($raw);
    return (json_last_error() === JSON_ERROR_NONE && $obj instanceof stdClass) ? $obj : null;
}
function validarProducto(?object $d, bool $requiereId = false): bool
{
    return $d !== null && isset($d->nombre, $d->precio, $d->categoria, $d->proveedor) && trim((string)$d->nombre) !== '' && is_numeric($d->precio) && (float)$d->precio >= 0 && trim((string)$d->categoria) !== '' && trim((string)$d->proveedor) !== '' && (!$requiereId || isset($d->id) && (int)$d->id > 0);
}
try {
    $producto = new Producto();
    $metodo = $_SERVER['REQUEST_METHOD'];
    if ($metodo === 'GET') {
        if (isset($_GET['id'])) {
            $fila = $producto->porId((int)$_GET['id']);
            if (!$fila) respuesta(404, ['mensaje' => 'Producto no encontrado']);
            respuesta(200, ['datos' => $fila]);
        }
        if (isset($_GET['categoria'])) respuesta(200, ['datos' => $producto->porCategoria((string)$_GET['categoria'])]);
        if (isset($_GET['proveedor'])) respuesta(200, ['datos' => $producto->porProveedor((string)$_GET['proveedor'])]);
        respuesta(200, ['datos' => $producto->todos()]);
    }
    if ($metodo === 'POST') {
        $d = objetoDesdeJson();
        if (!validarProducto($d)) respuesta(400, ['mensaje' => 'JSON o datos del producto incorrectos']);
        $producto->setNombre(trim($d->nombre));
        $producto->setPrecio((float)$d->precio);
        $producto->setCategoria(trim($d->categoria));
        $producto->setProveedor(trim($d->proveedor));
        $producto->insertar();
        respuesta(200, ['mensaje' => 'Se ha dado de alta el producto']);
    }
    if ($metodo === 'PUT') {
        $d = objetoDesdeJson();
        if (!validarProducto($d, true)) respuesta(400, ['mensaje' => 'JSON o datos del producto incorrectos']);
        if (!$producto->porId((int)$d->id)) respuesta(404, ['mensaje' => 'Producto no encontrado']);
        $producto->setId((int)$d->id);
        $producto->setNombre(trim($d->nombre));
        $producto->setPrecio((float)$d->precio);
        $producto->setCategoria(trim($d->categoria));
        $producto->setProveedor(trim($d->proveedor));
        $producto->modificar();
        respuesta(200, ['mensaje' => 'Producto modificado correctamente']);
    }
    if ($metodo === 'DELETE') {
        parse_str(file_get_contents('php://input'), $datos);
        $id = (int)($datos['id'] ?? $_GET['id'] ?? 0);
        if ($id < 1 || !$producto->porId($id)) respuesta(404, ['mensaje' => 'Producto no encontrado']);
        $producto->eliminar($id);
        respuesta(200, ['mensaje' => 'Se ha borrado correctamente']);
    }
    header('Allow: GET, POST, PUT, DELETE');
    respuesta(405, ['mensaje' => 'Método no permitido']);
} catch (Throwable $e) {
    respuesta(500, ['mensaje' => 'Error interno del servidor']);
}