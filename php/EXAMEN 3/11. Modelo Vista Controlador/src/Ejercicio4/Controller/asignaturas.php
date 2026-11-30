<?php
session_start();
require_once __DIR__ . '/../Model/Asignatura.php';

$data = [
    'asignaturas' => Asignatura::getAsignaturas()
];

require __DIR__ . '/../View/asignaturas_view.php';
