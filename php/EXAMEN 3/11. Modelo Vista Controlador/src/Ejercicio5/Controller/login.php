<?php
require_once __DIR__ . '/sesion.php';

if (estaLogueado()) {
    header('Location: index.php');
    exit;
}

require __DIR__ . '/../View/login_view.php';
