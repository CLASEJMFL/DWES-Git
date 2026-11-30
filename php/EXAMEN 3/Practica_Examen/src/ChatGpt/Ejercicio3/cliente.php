<!doctype html>
<html lang="es">
<meta charset="utf-8">
<title>Cliente API productos</title>

<body>
    <h1>Cliente de la API de productos</h1>
    <h2>GET: consultar producto por ID</h2>
    <form method="get" action="cliente.php"><input type="number" name="id" min="1" required><button>Consultar</button></form>
    <h2>POST: alta de producto</h2>
    <form method="post" action="cliente.php"><input type="hidden" name="metodo" value="POST"><input name="nombre" placeholder="Nombre" required><input name="precio" type="number" step="0.01" min="0" placeholder="Precio" required><input name="categoria" placeholder="Categoría" required><input name="proveedor" placeholder="Proveedor" required><button>Insertar</button></form>
    <h2>PUT: modificar producto</h2>
    <form method="post" action="cliente.php"><input type="hidden" name="metodo" value="PUT"><input name="id" type="number" min="1" placeholder="ID" required><input name="nombre" placeholder="Nombre" required><input name="precio" type="number" step="0.01" min="0" placeholder="Precio" required><input name="categoria" placeholder="Categoría" required><input name="proveedor" placeholder="Proveedor" required><button>Modificar</button></form>
    <h2>DELETE: eliminar producto</h2>
    <form method="post" action="cliente.php"><input type="hidden" name="metodo" value="DELETE"><input name="id" type="number" min="1" required><button>Eliminar</button></form>
    <?php
    $url = 'http://localhost:8080/ChatGpt/Ejercicio3/api.php';
    $respuesta = null;
    $codigo = null;
    if (isset($_GET['id'])) {
        $url .= '?id=' . (int)$_GET['id'];
        $respuesta = @file_get_contents($url);
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['metodo'])) {
        $m = $_POST['metodo'];
        $payload = $_POST;
        unset($payload['metodo']);
        $opciones = ['http' => ['method' => $m, 'header' => "Content-Type: application/json
", 'content' => json_encode($payload), 'ignore_errors' => true]];
        if ($m === 'DELETE') {
            $opciones['http']['header'] = "Content-Type: application/x-www-form-urlencoded
";
            $opciones['http']['content'] = http_build_query(['id' => $payload['id']]);
        }
        $contexto = stream_context_create($opciones);
        $respuesta = @file_get_contents($url, false, $contexto);
    }
    if ($respuesta !== null) {
        echo '<h2>Respuesta</h2><pre>' . htmlspecialchars($respuesta) . '</pre>';
    }
    ?>
</body>

</html>