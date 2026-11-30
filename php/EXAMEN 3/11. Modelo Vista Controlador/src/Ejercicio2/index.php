
<?php

require_once "Articulo.php";

// Obtener todos los artículos
$articulos = Articulo::getArticulos();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Blog</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Mi Blog</h1>
        <p>Bienvenido a mi blog personal</p>
    </header>

    <main>

        <h2>Artículos publicados</h2>

        <?php if (count($articulos) > 0) { ?>

            <div class="contenedor-articulos">

                <?php foreach ($articulos as $articulo) { ?>

                    <article>

                        <h2>
                            <?= htmlspecialchars($articulo->getTitulo()) ?>
                        </h2>

                        <p class="fecha">
                            Fecha de publicación:
                            <?= htmlspecialchars($articulo->getFecha()) ?>
                        </p>

                        <p class="contenido">
                            <?= nl2br(htmlspecialchars($articulo->getContenido())) ?>
                        </p>

                        <div class="acciones">

                            <a
                                href="editar.php?id=<?= $articulo->getId() ?>"
                                class="btn-editar"
                            >
                                Editar
                            </a>

                        </div>

                    </article>

                <?php } ?>

            </div>

        <?php } else { ?>

            <p class="sin-articulos">
                Todavía no hay artículos publicados.
            </p>

        <?php } ?>

    </main>

    <footer>
        <p>&copy; 2026 - Mi Blog</p>
    </footer>

</body>
</html>
