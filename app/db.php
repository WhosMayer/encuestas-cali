<?php
declare(strict_types=1);

function conectar(): PDO
{
    $usuario = getenv('ENCUESTAS_DB_USER') ?: 'root';
    $clave = getenv('ENCUESTAS_DB_PASSWORD') ?: '';
    $opciones = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    $dsnConfigurado = getenv('ENCUESTAS_DSN');
    $conexiones = $dsnConfigurado
        ? [$dsnConfigurado]
        : [
            'mysql:host=127.0.0.1;port=3307;dbname=encuestas_cali;charset=utf8mb4',
            'mysql:host=127.0.0.1;port=3306;dbname=encuestas_cali;charset=utf8mb4',
        ];

    $ultimoError = null;
    foreach ($conexiones as $dsn) {
        try {
            return new PDO($dsn, $usuario, $clave, $opciones);
        } catch (PDOException $error) {
            $ultimoError = $error;
        }
    }

    throw $ultimoError ?? new PDOException('No fue posible conectar con la base de datos.');
}
