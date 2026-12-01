<?php

$metodo = $_SERVER['REQUEST_METHOD'];

$codigo = 200;
$mensaje = "OK";
$devolver = [];

// Leemos los archivos JSON
$alumnos = json_decode(file_get_contents("alumnos.json"), true);
$asignaturas = json_decode(file_get_contents("asignaturas.json"), true);
$matriculas = json_decode(file_get_contents("matriculas.json"), true);

// GET: consultas
if ($metodo == "GET") {

    // Alumnos de un grupo
    if (isset($_GET['grupo'])) {

        foreach ($alumnos as $alumno) {

            if ($alumno['grupo'] == $_GET['grupo']) {

                $devolver[] = $alumno;

            }

        }

    // Alumnos cuyo nombre contiene una cadena
    } else if (isset($_GET['nombre'])) {

        foreach ($alumnos as $alumno) {

            if (stripos($alumno['nombre'], $_GET['nombre']) !== false) {

                $devolver[] = $alumno;

            }

        }

    // Asignaturas de un alumno
    } else if (isset($_GET['id_alumno'])) {

        foreach ($matriculas as $matricula) {

            if ($matricula['id_alumno'] == $_GET['id_alumno']) {

                foreach ($asignaturas as $asignatura) {

                    if ($asignatura['id'] == $matricula['id_asignatura']) {

                        $devolver[] = $asignatura;

                    }

                }

            }

        }

    } else {

        $codigo = 400;
        $mensaje = "FALTAN PARAMETROS";

    }

    if ($codigo == 200 && count($devolver) == 0) {

        $codigo = 400;
        $mensaje = "NO SE HAN ENCONTRADO DATOS";

    }

// POST: matricular un alumno
} else if ($metodo == "POST") {

    $id_alumno = $_POST['id_alumno'] ?? null;
    $id_asignatura = $_POST['id_asignatura'] ?? null;

    if ($id_alumno && $id_asignatura) {

        $alumnoExiste = false;
        $asignaturaExiste = false;
        $matriculaExiste = false;

        // Comprobamos que exista el alumno
        foreach ($alumnos as $alumno) {

            if ($alumno['id'] == $id_alumno) {

                $alumnoExiste = true;

            }

        }

        // Comprobamos que exista la asignatura
        foreach ($asignaturas as $asignatura) {

            if ($asignatura['id'] == $id_asignatura) {

                $asignaturaExiste = true;

            }

        }

        // Comprobamos si ya está matriculado
        foreach ($matriculas as $matricula) {

            if (
                $matricula['id_alumno'] == $id_alumno &&
                $matricula['id_asignatura'] == $id_asignatura
            ) {

                $matriculaExiste = true;

            }

        }

        if (!$alumnoExiste || !$asignaturaExiste) {

            $codigo = 400;
            $mensaje = "ALUMNO O ASIGNATURA NO ENCONTRADOS";

        } else if ($matriculaExiste) {

            $codigo = 400;
            $mensaje = "EL ALUMNO YA ESTA MATRICULADO";

        } else {

            $matriculas[] = [
                "id_alumno" => (int)$id_alumno,
                "id_asignatura" => (int)$id_asignatura
            ];

            file_put_contents(
                "matriculas.json",
                json_encode($matriculas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );

            $mensaje = "MATRICULA REALIZADA CORRECTAMENTE";

        }

    } else {

        $codigo = 400;
        $mensaje = "FALTAN PARAMETROS";

    }

// PUT: cambiar grupo
} else if ($metodo == "PUT") {

    parse_str(file_get_contents("php://input"), $parametros);

    $id_alumno = $parametros['id_alumno'] ?? null;
    $grupo = $parametros['grupo'] ?? null;

    if ($id_alumno && $grupo) {

        $encontrado = false;

        foreach ($alumnos as &$alumno) {

            if ($alumno['id'] == $id_alumno) {

                $alumno['grupo'] = $grupo;
                $encontrado = true;

            }

        }

        unset($alumno);

        if ($encontrado) {

            file_put_contents(
                "alumnos.json",
                json_encode($alumnos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );

            $mensaje = "GRUPO CAMBIADO CORRECTAMENTE";

        } else {

            $codigo = 400;
            $mensaje = "ALUMNO NO ENCONTRADO";

        }

    } else {

        $codigo = 400;
        $mensaje = "FALTAN PARAMETROS";

    }

// DELETE: borrar alumno
} else if ($metodo == "DELETE") {

    parse_str(file_get_contents("php://input"), $parametros);

    $id_alumno = $parametros['id_alumno'] ?? null;

    if ($id_alumno) {

        $encontrado = false;

        // Buscamos el alumno
        foreach ($alumnos as $clave => $alumno) {

            if ($alumno['id'] == $id_alumno) {

                unset($alumnos[$clave]);
                $encontrado = true;

            }

        }

        if ($encontrado) {

            // Eliminamos las matrículas del alumno
            foreach ($matriculas as $clave => $matricula) {

                if ($matricula['id_alumno'] == $id_alumno) {

                    unset($matriculas[$clave]);

                }

            }

            // Reordenamos los índices
            $alumnos = array_values($alumnos);
            $matriculas = array_values($matriculas);

            // Guardamos los cambios
            file_put_contents(
                "alumnos.json",
                json_encode($alumnos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );

            file_put_contents(
                "matriculas.json",
                json_encode($matriculas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );

            $mensaje = "ALUMNO BORRADO CORRECTAMENTE";

        } else {

            $codigo = 400;
            $mensaje = "ALUMNO NO ENCONTRADO";

        }

    } else {

        $codigo = 400;
        $mensaje = "FALTA EL ID DEL ALUMNO";

    }

} else {

    $codigo = 400;
    $mensaje = "METODO NO VALIDO";

}

// Devolvemos el código y el mensaje HTTP
header("HTTP/1.1 $codigo $mensaje");
header("Content-Type: application/json;charset=utf-8");

// Devolvemos los datos en JSON
echo json_encode($devolver, JSON_UNESCAPED_UNICODE);

?>