<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Cliente API alumnos</title></head><body>
<h1>Cliente de la API de alumnos y matrículas</h1>
<p>Consultas GET se envían por URL. POST, PUT y DELETE se envían como JSON al servidor.</p>
<h2>GET — consultas</h2>
<form method="get" action="alumnos_api.php">
<label>Curso <input name="curso" placeholder="2DAW"></label>
<label>Nombre contiene <input name="nombre"></label>
<label>Matrícula (asignaturas) <input name="matricula"></label><button>Consultar</button></form>
<h2>POST — matricular alumno</h2><form method="post" action="alumnos_cliente_accion.php">
<input type="hidden" name="metodo" value="POST"><label>Matrícula <input name="matricula" required></label>
<label>Código asignatura <input name="codigo_asignatura" type="number" required></label><button>Matricular</button></form>
<h2>PUT — cambiar de grupo</h2><form method="post" action="alumnos_cliente_accion.php">
<input type="hidden" name="metodo" value="PUT"><label>Matrícula <input name="matricula" required></label>
<label>Nuevo curso <input name="curso" required></label><button>Cambiar grupo</button></form>
<h2>DELETE — borrar alumno</h2><form method="post" action="alumnos_cliente_accion.php">
<input type="hidden" name="metodo" value="DELETE"><label>Matrícula <input name="matricula" required></label><button>Borrar alumno</button></form>
<p><a href="../index.php">Volver</a></p></body></html>
