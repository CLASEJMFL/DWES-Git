<?php
session_start();
require_once __DIR__ . '/../Model/Producto.php';

$data = [
    'productos' => Producto::getProductos()
];

require __DIR__ . '/../View/index_view.php';
