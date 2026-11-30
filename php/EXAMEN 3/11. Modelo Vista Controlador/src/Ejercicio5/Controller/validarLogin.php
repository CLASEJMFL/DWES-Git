<?php
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/../Model/Usuario.php';

$nombre = trim($_POST['nombre'] ?? '');
$pass = $_POST['pass'] ?? '';

$usuario = Usuario::getUsuarioByNombre($nombre);

if ($usuario !== null && $usuario->comprobarPass($pass)) {
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = (int)$usuario->getId();
    $_SESSION['usuario_nombre'] = $usuario->getNombre();
    $_SESSION['rol'] = $usuario->getRol();
    header('Location: index.php');
} else {
    $_SESSION['error'] = 'Usuario o contraseña incorrectos.';
    header('Location: login.php');
}
exit;
