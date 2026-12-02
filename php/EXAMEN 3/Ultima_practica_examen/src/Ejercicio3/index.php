<?php
require_once "AlmacenJSON.php";

$almacen = new AlmacenJSON();
$alumnos = $almacen->todos();

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Alumnos JSON</title>
</head>

<body>
    <h1>Ejercicio 3: objeto Alumno y archivo JSON</h1>

    <p><a href="../index.php">← Menú principal</a></p>

    <h2>Insertar alumno (POST)</h2>

    <form action="procesar.php" method="POST">
        Nombre <input name="nombre" required>

        Nota <input name="nota" type="number" min="0" max="10" step="0.01" required>

        Módulo
        <select name="modulo">
            <option>PHP</option>
            <option>Java</option>
            <option>HTML</option>
            <option>CSS</option>
        </select>

        Grupo
        <select name="grupo">
            <option>A</option>
            <option>B</option>
        </select>

        <button type="submit">Guardar</button>
    </form>

    <h2>Alumnos guardados en alumnos.json</h2>

    <table>
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>Nota</th>
            <th>Módulo</th>
            <th>Grupo</th>
            <th>Acciones REST</th>
        </tr>

        <?php foreach ($alumnos as $i => $a): ?>
            <tr>
                <td><?= $i ?></td>
                <td><?= htmlspecialchars($a["nombre"]) ?></td>
                <td><?= htmlspecialchars((string)$a["nota"]) ?></td>
                <td><?= htmlspecialchars($a["modulo"]) ?></td>
                <td><?= htmlspecialchars($a["grupo"]) ?></td>
                <td>
                    <button type="button" onclick="editar(<?= $i ?>,<?= htmlspecialchars(json_encode($a), ENT_QUOTES) ?>)">
                        Editar (PUT)
                    </button>

                    <button type="button" onclick="borrar(<?= $i ?>)">
                        Eliminar (DELETE)
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2 id="tituloEdicion">Modificar alumno (PUT)</h2>

    <div id="edicion" hidden>
        <form id="formEditar">
            <input type="hidden" name="indice" id="indice">

            Nombre <input name="nombre" id="nombre" required>

            Nota <input name="nota" id="nota" type="number" min="0" max="10" step="0.01" required>

            Módulo
            <select name="modulo" id="modulo">
                <option>PHP</option>
                <option>Java</option>
                <option>HTML</option>
                <option>CSS</option>
            </select>

            Grupo
            <select name="grupo" id="grupo">
                <option>A</option>
                <option>B</option>
            </select>

            <button type="submit">Actualizar</button>

            <button type="button" onclick="document.getElementById('edicion').hidden=true">
                Cancelar
            </button>
        </form>
    </div>

    <p>
        <a href="api.php" target="_blank">
            Consultar el JSON mediante GET (API)
        </a>
    </p>

    <script>
        function editar(i, a) {
            document.getElementById('edicion').hidden = false;
            document.getElementById('indice').value = i;

            for (const k of ['nombre', 'nota', 'modulo', 'grupo']) {
                document.getElementById(k).value = a[k];
            }

            window.scrollTo(0, document.body.scrollHeight);
        }

        async function borrar(i) {
            if (!confirm('¿Eliminar este alumno?')) return;

            const r = await fetch('api.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    indice: i
                })
            });

            const d = await r.json();
            alert(d.mensaje);
            location.reload();
        }

        document.getElementById('formEditar').addEventListener('submit', async e => {
            e.preventDefault();

            const r = await fetch('api.php', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams(new FormData(e.target))
            });

            const d = await r.json();
            alert(d.mensaje);

            if (r.ok) location.reload();
        });
    </script>
</body>

</html>