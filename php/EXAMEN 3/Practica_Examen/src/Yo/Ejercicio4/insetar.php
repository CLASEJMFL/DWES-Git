<?php
require_once __DIR__ . '/../../conexion.php';
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertar clientes</title>
</head>
<body>
    <h1>Formulario insertar clientes</h1>
    <form action="" method="post">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th><input type="text" name="nombre"></th>
                    <th><input type="text" name="apellido"></th>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2"><button type="submit">Añadir Usuario</button></th>
                </tr>
            </tfoot>
        </table>
    </form>
</body>
</html>