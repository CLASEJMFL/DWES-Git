<?php

$url = "http://localhost:8080/Ejercicio4/matriculas.php";

$metodo = "";
$datos = [];
$parametros = "";

// Consultas GET
if (isset($_REQUEST['consultaGrupo'])) {

    $metodo = "GET";
    $parametros = "?grupo=" . urlencode($_REQUEST['grupo']);

} else if (isset($_REQUEST['consultaNombre'])) {

    $metodo = "GET";
    $parametros = "?nombre=" . urlencode($_REQUEST['nombre']);

} else if (isset($_REQUEST['consultaAsignaturas'])) {

    $metodo = "GET";
    $parametros = "?id_alumno=" . $_REQUEST['id_alumno'];

// Matricular: POST
} else if (isset($_REQUEST['matricular'])) {

    $metodo = "POST";

    $datos = [
        "id_alumno" => $_REQUEST['id_alumno'],
        "id_asignatura" => $_REQUEST['id_asignatura']
    ];

// Cambiar grupo: PUT
} else if (isset($_REQUEST['cambiarGrupo'])) {

    $metodo = "PUT";

    $datos = [
        "id_alumno" => $_REQUEST['id_alumno'],
        "grupo" => $_REQUEST['grupo']
    ];

// Borrar alumno: DELETE
} else if (isset($_REQUEST['borrarAlumno'])) {

    $metodo = "DELETE";

    $datos = [
        "id_alumno" => $_REQUEST['id_alumno']
    ];

} else {

    exit("Petición no válida");

}

// Creamos el contexto de la petición
$opciones = [
    "http" => [
        "header" => "Content-type: application/x-www-form-urlencoded\r\n",
        "method" => $metodo,
        "content" => http_build_query($datos)
    ]
];

$contexto = stream_context_create($opciones);

// Realizamos la petición
$respuesta = @file_get_contents(
    $url . $parametros,
    false,
    $contexto
);

if ($respuesta !== false) {

    $resultado = json_decode($respuesta);

    $codigo = substr($http_response_header[0], 9, 3);
    $mensaje = substr($http_response_header[0], 13);

    echo "STATUS: " . $codigo . "<br>";
    echo "MENSAJE: " . $mensaje . "<br>";

    if ($codigo == 200) {

        echo "<h2>Resultado</h2>";

        foreach ($resultado as $dato) {

            echo "<p>";

            foreach ($dato as $campo => $valor) {

                echo $campo . ": " . $valor . "<br>";

            }

            echo "</p><hr>";

        }

    }

} else {

    echo "No se pudo conectar con el servicio";

}

echo "<a href='index.php'>Volver</a>";

?>