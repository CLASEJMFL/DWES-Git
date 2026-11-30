<?php
require_once "Articulo.php";
// Obtener todos los artículos de la base de datos
$articulos = Articulo::getArticulos();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Cabecera -->
    <header>
        <h1>Mi Blog</h1>
        <p>Bienvenido a mi blog personal</p>
    </header>
    <!-- Contenido principal -->
    <main>

        <h2>Artículos publicados</h2>
        <?php
        if (count($articulos) > 0) {
            foreach ($articulos as $articulo) {
        ?>

                <article>
                    <h2><?= htmlspecialchars($articulo->getTitulo()) ?></h2>
                    <p class="fecha">Fecha de publicación:<?= htmlspecialchars($articulo->getFecha()) ?></p>
                    <p><?= nl2br(htmlspecialchars($articulo->getContenido())) ?></p>
                </article>
        <?php
            }
        } else {
            echo "<p>Todavía no hay artículos publicados.</p>";
        }
        ?>
    </main>
    <!-- Pie de página -->
    <footer>
        <p>&copy; 2026 - Mi Blog</p>
    </footer>
</body>
</html>
