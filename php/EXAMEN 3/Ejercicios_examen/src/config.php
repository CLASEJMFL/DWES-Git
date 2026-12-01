<?php
// Parámetros comunes de conexión; dentro de Docker el servidor MySQL se llama db.
const DB_HOST = 'db';
const DB_USER = 'root';
const DB_PASS = 'root';

function conectar(string $base): PDO {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname={$base};charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        throw new RuntimeException('No se pudo establecer la conexión con la base de datos.', 0, $e);
    }
}
