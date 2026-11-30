<?php
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/../Model/Producto.php';

requiereLogin();

$data = [
    'usuario' => $_SESSION['usuario_nombre'],
    'productos' => Producto::getProductos()
];

// Vistas distintas según el perfil del usuario
if ($_SESSION['rol'] === 'admin') {
    require __DIR__ . '/../View/index_admin_view.php';
} else {
    require __DIR__ . '/../View/index_view.php';
}
