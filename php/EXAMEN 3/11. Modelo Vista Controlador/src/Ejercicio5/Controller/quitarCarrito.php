<?php
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/../Model/Cesta.php';
requiereRol('cliente');

$codigo = filter_input(INPUT_GET, 'codigo', FILTER_VALIDATE_INT);
if ($codigo) {
    Cesta::quitar($_SESSION['usuario_id'], $codigo);
}
header('Location: verCarrito.php');
exit;
