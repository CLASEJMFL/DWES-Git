
<?php

require_once "Articulo.php";

// Comprobar que se recibe un ID
if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    header("Location: index.php");
    exit;
}

// Obtener el artículo
$articulo = Articulo::getArticuloPorId($_GET["id"]);

// Comprobar que existe
if (!$articulo) {
    header("Location: index.php");
    exit;
}

$error = "";

// Procesar el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titulo = trim($_POST["titulo"] ?? "");
    $contenido = trim($_POST["contenido"] ?? "");

    if ($titulo == "" || $contenido == "") {

        $error = "Todos los campos son obligatorios.";

    } else {

        $articulo = new Articulo(
            $_GET["id"],
            $titulo,
            $articulo->getFecha(),
            $contenido
        );

        if ($articulo->update()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "No se ha podido modificar el artículo.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar artículo - Mi Blog</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Mi Blog</h1>
        <p>Modifica tu artículo</p>
    </header>

    <main>

        <section class="formulario">

            <h2>Editar artículo</h2>

            <?php if ($error != "") { ?>
                <p class="error">
                    <?= htmlspecialchars($error) ?>
                </p>
            <?php } ?>

            <form method="POST">

                <label for="titulo">Título:</label>

                <input
                    type="text"
                    id="titulo"
                    name="titulo"
                    value="<?= htmlspecialchars($articulo->getTitulo()) ?>"
                    required
                >

                <label for="contenido">Contenido:</label>

                <textarea
                    id="contenido"
                    name="contenido"
                    rows="10"
                    required
                ><?= htmlspecialchars($articulo->getContenido()) ?></textarea>

                <button type="submit">Guardar cambios</button>

                <a href="index.php" class="btn-volver">
                    Volver al blog
                </a>

            </form>

        </section>

    </main>

    <footer>
        <p>&copy; 2026 - Mi Blog</p>
    </footer>

</body>
</html>
