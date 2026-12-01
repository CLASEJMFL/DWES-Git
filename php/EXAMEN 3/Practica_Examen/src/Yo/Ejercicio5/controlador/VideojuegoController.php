
<?php

require_once __DIR__ . '/../modelo/Videojuego.php';

$videojuego = new Videojuego();

// INSERTAR Y MODIFICAR

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $accion = $_POST['accion'] ?? '';

    $nombre = trim($_POST['nombre'] ?? '');
    $plataforma = trim($_POST['plataforma'] ?? '');
    $genero = trim($_POST['genero'] ?? '');
    $precio = $_POST['precio'] ?? '';

    if ($nombre == '' || $plataforma == '' || $genero == '' ||
        !is_numeric($precio) || $precio < 0) {
        die("Datos no válidos");
    }

    $videojuego->setNombre($nombre);
    $videojuego->setPlataforma($plataforma);
    $videojuego->setGenero($genero);
    $videojuego->setPrecio($precio);

    if ($accion == 'insertar') {

        $videojuego->insertar();

    } elseif ($accion == 'modificar') {

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            die("ID no válido");
        }

        $videojuego->setId($id);
        $videojuego->modificar();

    } else {
        die("Acción no válida");
    }

    header("Location: ../index.php");
    exit;
}

// ELIMINAR

if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar') {

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        die("ID no válido");
    }

    $videojuego->eliminar($id);

    header("Location: ../index.php");
    exit;
}

