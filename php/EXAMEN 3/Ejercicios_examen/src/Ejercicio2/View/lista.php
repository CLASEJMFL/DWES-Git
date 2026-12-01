<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Pizzería MVC</title></head><body>
<h1>Catálogo de pizzas (MVC)</h1>
<table border="1" cellpadding="6"><tr><th>Nombre</th><th>Ingredientes</th><th>Precio</th><th>Acciones</th></tr>
<?php foreach ($pizzas as $pizza): ?>
<tr><td><?= htmlspecialchars($pizza->getNombre()) ?></td><td><?= htmlspecialchars($pizza->getIngredientes()) ?></td><td><?= number_format($pizza->getPrecio(),2) ?> €</td>
<td><a href="accion.php?accion=editar&id=<?= $pizza->getId() ?>">Editar</a>
<form method="post" action="accion.php" style="display:inline" onsubmit="return confirm('¿Eliminar pizza?')">
<input type="hidden" name="accion" value="borrar"><input type="hidden" name="id" value="<?= $pizza->getId() ?>"><button>Borrar</button></form></td></tr>
<?php endforeach; ?></table>
<h2>Nueva pizza</h2><?php $pizza=null; require __DIR__ . '/formulario.php'; ?>
<p><a href="../index.php">Volver</a></p></body></html>
