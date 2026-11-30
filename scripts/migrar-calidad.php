<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../app/db.php';

// Crea las tablas de encuestas y revisión de calidad sin tocar los datos existentes.
$sql = file_get_contents(__DIR__ . '/../sql/schema.sql');
preg_match_all('/CREATE TABLE IF NOT EXISTS (encuestas|encuesta_menores) \(.*?\n\);/s', $sql, $tablas);
if (count($tablas[0]) !== 2) {
    fwrite(STDERR, "No se encontraron las tablas de calidad en sql/schema.sql.\n");
    exit(1);
}

$db = conectar();
foreach ($tablas[0] as $tabla) {
    $db->exec(rtrim($tabla, ';') . ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
}
echo "Migración de calidad completada.\n";
