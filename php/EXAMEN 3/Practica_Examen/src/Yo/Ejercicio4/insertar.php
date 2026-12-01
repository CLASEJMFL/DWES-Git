<?php

require_once __DIR__ . '/../../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['nombre']) && isset($_POST['apellidos'])) {

        $nombre = trim($_POST['nombre']);
        $apellidos = trim($_POST['apellidos']);

        if ($nombre == '' || $apellidos == '') {
            die("Debes rellenar todos los campos");
        }

        $sql = "INSERT INTO clientes (nombre, apellidos)
                VALUES (:nombre, :apellidos)";

        $consulta = $CONEXION->prepare($sql);

        $consulta->execute([
            ':nombre' => $nombre,
            ':apellidos' => $apellidos
        ]);

        header("Location: listar.php");
        exit;

    }
}

?>