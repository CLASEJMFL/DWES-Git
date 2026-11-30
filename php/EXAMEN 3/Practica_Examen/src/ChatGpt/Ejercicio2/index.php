<?php
require_once __DIR__ . '/controlador/PizzaController.php';
require __DIR__ . '/vista/pizzas.php';

$c = new PizzaController();
$error = '';
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'guardar') {
        $c->guardar($_POST);
        header('Location: index.php');
        exit;
    }
    if (isset($_GET['borrar'])) {
        $c->borrar((int)$_GET['borrar']);
        header('Location: index.php');
        exit;
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
}
$pizzas = $c->listar();
$edicion = isset($_GET['editar']) ? $c->buscar((int)$_GET['editar']) : false;

