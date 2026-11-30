<?php
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/../Model/Producto.php';
requiereRol('admin');

$codigo = filter_input(INPUT_POST, 'codigo', FILTER_VALIDATE_INT);
$cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

$producto = $codigo ? Producto::getProductoById($codigo) : null;

if ($producto && $cantidad && $cantidad > 0 && $producto->reponer($cantidad)) {
    $_SESSION['mensaje'] = 'Stock de ' . $producto->getNombre() . ' actualizado.';
} else {
    $_SESSION['error'] = 'No se pudo añadir el stock (revisa la cantidad).';
}
header('Location: index.php');
exit;
