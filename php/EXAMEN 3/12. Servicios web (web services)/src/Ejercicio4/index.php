<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Servicio de matriculaciones</title>
</head>
<body>

<h1>Servicio web de matriculaciones</h1>

<form action="peticion.php" method="post">
    <h2>Consultar alumnos de un grupo</h2>

    Grupo:
    <input type="text" name="grupo" required>

    <input type="submit" name="consultaGrupo" value="Consultar">
</form>

<hr>

<form action="peticion.php" method="post">
    <h2>Buscar alumnos por nombre</h2>

    Nombre:
    <input type="text" name="nombre" required>

    <input type="submit" name="consultaNombre" value="Buscar">
</form>

<hr>

<form action="peticion.php" method="post">
    <h2>Consultar asignaturas de un alumno</h2>

    ID del alumno:
    <input type="number" name="id_alumno" required>

    <input type="submit" name="consultaAsignaturas" value="Consultar">
</form>

<hr>

<form action="peticion.php" method="post">
    <h2>Matricular alumno en asignatura</h2>

    ID del alumno:
    <input type="number" name="id_alumno" required><br>

    ID de la asignatura:
    <input type="number" name="id_asignatura" required><br>

    <input type="submit" name="matricular" value="Matricular">
</form>

<hr>

<form action="peticion.php" method="post">
    <h2>Cambiar grupo de un alumno</h2>

    ID del alumno:
    <input type="number" name="id_alumno" required><br>

    Nuevo grupo:
    <input type="text" name="grupo" required><br>

    <input type="submit" name="cambiarGrupo" value="Cambiar grupo">
</form>

<hr>

<form action="peticion.php" method="post">
    <h2>Borrar alumno</h2>

    ID del alumno:
    <input type="number" name="id_alumno" required>

    <input type="submit" name="borrarAlumno" value="Borrar">
</form>

</body>
</html>