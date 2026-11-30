<?php
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/../Model/Usuario.php';

$nombre = trim($_POST['nombre'] ?? '');
$pass = $_POST['pass'] ?? '';
$pass2 = $_POST['pass2'] ?? '';

if ($nombre === '' || $pass === '') {
    $_SESSION['error'] = 'Rellena todos los campos.';
    header('Location: registro.php');
} elseif ($pass !== $pass2) {
    $_SESSION['error'] = 'Las contraseñas no coinciden.';
    header('Location: registro.php');
} elseif (Usuario::getUsuarioByNombre($nombre) !== null) {
    $_SESSION['error'] = 'Ese nombre de usuario ya existe.';
    header('Location: registro.php');
} else {
    // Los registros desde la web siempre son clientes; el admin se crea en la BD
    $usuario = new Usuario(null, $nombre, $pass, 'cliente');
    $usuario->insert();
    $_SESSION['mensaje'] = 'Registro completado. Ya puedes iniciar sesión.';
    header('Location: login.php');
}
exit;
