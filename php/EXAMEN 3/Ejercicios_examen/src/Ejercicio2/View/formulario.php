<form method="post" action="accion.php">
<input type="hidden" name="accion" value="guardar">
<input type="hidden" name="id" value="<?= $pizza?->getId() ?? '' ?>">
<label>Nombre <input name="nombre" required value="<?= htmlspecialchars($pizza?->getNombre() ?? '',ENT_QUOTES) ?>"></label>
<label>Ingredientes <input name="ingredientes" required value="<?= htmlspecialchars($pizza?->getIngredientes() ?? '',ENT_QUOTES) ?>"></label>
<label>Precio <input name="precio" type="number" min=".01" step=".01" required value="<?= htmlspecialchars((string)($pizza?->getPrecio() ?? ''),ENT_QUOTES) ?>"></label>
<button>Guardar</button></form>
