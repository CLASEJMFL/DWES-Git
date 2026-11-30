<?php
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/../Model/Producto.php';
requiereRol('admin');

$codigo = filter_input(INPUT_GET, 'codigo', FILTER_VALIDATE_INT);
if ($codigo) {
    $producto = new Producto($codigo);
    $producto->delete();
    $_SESSION['mensaje'] = 'Producto eliminado.';
}
header('Location: index.php');
exit;
