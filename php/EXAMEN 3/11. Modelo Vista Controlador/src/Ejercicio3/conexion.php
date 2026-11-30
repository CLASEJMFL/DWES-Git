<?php
$HOST = 'db';
$DBNAME = 'ejercicios';
$USER = 'root';
$PASSWORD = 'root';

try {
    $CONEXION = new PDO(
        "mysql:host={$HOST};dbname={$DBNAME};charset=utf8mb4",
        $USER,
        $PASSWORD,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('Error de conexión con la base de datos: ' . htmlspecialchars($e->getMessage()));
}
