<!doctype html>
<html lang="es">
<meta charset="utf-8">
<title>Pizzería MVC</title>

<body>
    <h1>Gestión de pizzas</h1><?php if ($error): ?><p><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <h2><?= $edicion ? 'Modificar pizza' : 'Nueva pizza' ?></h2>
    <form method="post"><input type="hidden" name="accion" value="guardar"><?php if ($edicion): ?><input type="hidden" name="id" value="<?= (int)$edicion['id'] ?>"><?php endif; ?><label>Nombre <input name="nombre" value="<?= htmlspecialchars($edicion['nombre'] ?? '') ?>" required></label><label>Ingredientes <input name="ingredientes" value="<?= htmlspecialchars($edicion['ingredientes'] ?? '') ?>" required></label><label>Precio <input type="number" name="precio" min="0" step="0.01" value="<?= htmlspecialchars($edicion['precio'] ?? '') ?>" required></label><button><?= $edicion ? 'Guardar cambios' : 'Insertar' ?></button><?php if ($edicion): ?> <a href="index.php">Cancelar</a><?php endif; ?></form>
    <h2>Listado</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Ingredientes</th>
            <th>Precio</th>
            <th>Acción</th>
        </tr><?php foreach ($pizzas as $p): ?><tr>
                <td><?= (int)$p['id'] ?></td>
                <td><?= htmlspecialchars($p['nombre']) ?></td>
                <td><?= htmlspecialchars($p['ingredientes']) ?></td>
                <td><?= htmlspecialchars($p['precio']) ?></td>
                <td><a href="?editar=<?= (int)$p['id'] ?>">Editar</a> | <a href="?borrar=<?= (int)$p['id'] ?>" onclick="return confirm('¿Eliminar pizza?')">Eliminar</a></td>
            </tr><?php endforeach; ?>
    </table>
</body>

</html>