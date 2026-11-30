<?php
// Control de acceso. Cada controlador lo incluye en lugar de llamar a session_start().
session_start();

function estaLogueado()
{
    return isset($_SESSION['usuario_id']);
}

// Sin sesión iniciada, se manda al login
function requiereLogin()
{
    if (!estaLogueado()) {
        header('Location: login.php');
        exit;
    }
}

// Solo deja pasar al rol indicado ('admin' o 'cliente'); el otro vuelve al inicio
function requiereRol($rol)
{
    requiereLogin();
    if ($_SESSION['rol'] !== $rol) {
        $_SESSION['error'] = 'No tienes permiso para acceder a esa página.';
        header('Location: index.php');
        exit;
    }
}
