<?php
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/../Model/Producto.php';
requiereRol('admin');

$nombre = trim($_POST['nombre'] ?? '');
$precio = (float)str_replace(',', '.', $_POST['precio'] ?? '0');
$stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

if ($nombre === '' || $precio <= 0 || $stock === false || $stock === null || $stock < 0) {
    $_SESSION['error'] = 'Datos del producto no válidos.';
    header('Location: nuevoProducto.php');
    exit;
}

$producto = new Producto(null, $nombre, $precio, $stock);
$producto->insert();
$_SESSION['mensaje'] = 'Producto añadido.';
header('Location: index.php');
exit;
