<?php
session_start();
$_SESSION['carrito'] = [];
header('Location: verCarrito.php');
exit;
