<?php
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/../Model/Cesta.php';
requiereRol('cliente');

$data = [
    'lineas' => Cesta::getLineas($_SESSION['usuario_id'])
];

require __DIR__ . '/../View/carrito_view.php';
