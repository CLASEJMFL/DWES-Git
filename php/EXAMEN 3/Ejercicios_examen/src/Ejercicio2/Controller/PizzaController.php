<?php
require_once __DIR__ . '/../Model/Pizza.php';

// El controlador recibe la acción, llama al modelo y selecciona la vista.
class PizzaController {
    public function index(): void {
        $pizzas=Pizza::getAll();
        require __DIR__ . '/../View/lista.php';
    }
    public function guardar(): void {
        $id=($_POST['id'] ?? '') !== '' ? (int)$_POST['id'] : null;
        $pizza=new Pizza($id,trim($_POST['nombre'] ?? ''),trim($_POST['ingredientes'] ?? ''),(float)($_POST['precio'] ?? 0));
        if ($pizza->getNombre()==='' || $pizza->getPrecio()<=0) { http_response_code(400); exit('Datos de pizza no válidos.'); }
        $id ? $pizza->update() : $pizza->insert();
        header('Location: ../index.php'); exit;
    }
    public function borrar(): void {
        $pizza=Pizza::getById((int)($_POST['id'] ?? 0));
        if (!$pizza) { http_response_code(404); exit('Pizza no encontrada.'); }
        $pizza->delete();
        header('Location: ../index.php'); exit;
    }
    public function editar(): void {
        $pizza=Pizza::getById((int)($_GET['id'] ?? 0));
        if (!$pizza) { http_response_code(404); exit('Pizza no encontrada.'); }
        require __DIR__ . '/../View/formulario.php';
    }
}
