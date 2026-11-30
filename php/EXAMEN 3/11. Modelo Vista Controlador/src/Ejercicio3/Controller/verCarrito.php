<?php
session_start();
require_once __DIR__ . '/../Model/Producto.php';

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$productos = [];
foreach ($_SESSION['carrito'] as $codigo => $cantidad) {
    $producto = Producto::getProductoById((int)$codigo);
    if ($producto) {
        $productos[$codigo] = $producto;
    } else {
        unset($_SESSION['carrito'][$codigo]);
    }
}

$data = [
    'carrito' => $_SESSION['carrito'],
    'productos' => $productos
];

require __DIR__ . '/../View/carrito_view.php';
