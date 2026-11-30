<?php
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/../Model/Producto.php';
require_once __DIR__ . '/../Model/Cesta.php';
requiereRol('cliente');

$idCliente = $_SESSION['usuario_id'];
$codigo = filter_input(INPUT_GET, 'codigo', FILTER_VALIDATE_INT);

if ($codigo) {
    $producto = Producto::getProductoById($codigo);

    if ($producto) {
        // Hay que comparar el stock con lo que el cliente ya tiene en su cesta
        $cantidadActual = Cesta::getCantidad($idCliente, $codigo);

        if ($cantidadActual < (int)$producto->getStock()) {
            Cesta::anadir($idCliente, $codigo);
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
