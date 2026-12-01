<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Cliente API productos</title></head><body>
<h1>Cliente de la API de productos</h1>
<p>Este formulario actúa como cliente HTTP y envía peticiones al servidor api.php.</p>
<h2>GET — listar o filtrar</h2><form method="get" action="api.php">
<label>ID (opcional) <input name="id" type="number"></label>
<label>Categoría <input name="categoria"></label><label>Proveedor <input name="proveedor"></label><button>Enviar GET</button></form>
<h2>POST — alta</h2><form method="post" action="cliente_accion.php">
<input type="hidden" name="metodo" value="POST">
<label>Nombre <input name="nombre" required></label><label>Precio <input name="precio" type="number" step=".01" required></label>
<label>Imagen URL <input name="imagen_url"></label><label>Categoría <input name="categoria" required></label>
<label>Proveedor <input name="proveedor" required></label><button>Dar de alta</button></form>
<h2>PUT — actualizar</h2><form method="post" action="cliente_accion.php">
<input type="hidden" name="metodo" value="PUT"><label>ID <input name="id" type="number" required></label>
<label>Nombre nuevo <input name="nombre"></label><label>Precio nuevo <input name="precio" type="number" step=".01"></label>
<label>Categoría nueva <input name="categoria"></label><label>Proveedor nuevo <input name="proveedor"></label><button>Actualizar</button></form>
<h2>DELETE — borrar</h2><form method="post" action="cliente_accion.php">
<input type="hidden" name="metodo" value="DELETE"><label>ID <input name="id" type="number" required></label><button>Borrar</button></form>
<p><a href="convertir.php">Ver JSON de productos</a> · <a href="convertir.php?formato=csv">Descargar CSV</a></p>
<p><a href="api.php?externa=https%3A%2F%2Fiespoligonosur.com">Probar acceso a iespoligonosur.com</a></p>
<p><a href="../index.php">Volver</a></p></body></html>
