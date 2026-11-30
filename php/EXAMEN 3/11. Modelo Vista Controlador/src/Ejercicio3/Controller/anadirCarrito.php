<?php
session_start();
require_once __DIR__ . '/../Model/Producto.php';

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$codigo = filter_input(INPUT_GET, 'codigo', FILTER_VALIDATE_INT);
if ($codigo !== false && $codigo !== null && $codigo > 0) {
    $producto = Producto::getProductoById($codigo);

    if ($producto) {
        $cantidadActual = (int)($_SESSION['carrito'][$codigo] ?? 0);

        if ($cantidadActual < (int)$producto->getStock()) {
            $_SESSION['carrito'][$codigo] = $cantidadActual + 1;
        } else {
            $_SESSION['error'] = 'No hay suficiente stock disponible.';
        }
    } else {
        $_SESSION['error'] = 'El producto solicitado no existe.';
    }
} else {
    $_SESSION['error'] = 'Código de producto no válido.';
}

header('Location: index.php');
exit;
