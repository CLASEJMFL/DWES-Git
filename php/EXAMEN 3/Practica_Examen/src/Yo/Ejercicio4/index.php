<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de clientes</title>
</head>
<body>

    <h1>Gestión de clientes</h1>

    <form action="insertar.php" method="POST">

        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <br><br>

        <label>Apellidos:</label>
        <input type="text" name="apellidos" required>

        <br><br>

        <button type="submit">Añadir cliente</button>

    </form>

    <br>

    <a href="listar.php">Listar clientes</a>
    <br>
    <a href="clientes_frecuentes.php">Clientes frecuentes</a>
    <br>
    <a href="exportar_csv.php">Exportar CSV</a>
    <br>
    <a href="exportar_json.php">Exportar JSON</a>

</body>
</html>