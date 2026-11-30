<?php
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/../Model/Cesta.php';
requiereRol('cliente');

Cesta::vaciar($_SESSION['usuario_id']);
header('Location: verCarrito.php');
exit;
