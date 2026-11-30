<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../app/db.php';

$db = conectar();
$columnas = $db->query('SHOW COLUMNS FROM puntos')->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('latitud', $columnas, true)) {
    $db->exec('ALTER TABLE puntos ADD latitud DECIMAL(9,6) NULL, ADD longitud DECIMAL(9,6) NULL');
}

$puntos = [
    [1, 'Punto Comuna 1', 3.469100, -76.562000], [6, 'Punto Comuna 6', 3.492000, -76.501000],
    [7, 'Punto Comuna 7', 3.466000, -76.486000], [13, 'Punto Comuna 13', 3.422000, -76.485000],
    [14, 'Punto Comuna 14', 3.419000, -76.475000], [20, 'Punto Comuna 20', 3.414000, -76.549000],
    [21, 'Punto Comuna 21', 3.426000, -76.463000], [17, 'Oficina principal', 3.383000, -76.535000],
];
$guardarPunto = $db->prepare(
    'INSERT INTO puntos (comuna, nombre, latitud, longitud) VALUES (?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), latitud = VALUES(latitud), longitud = VALUES(longitud)'
);
foreach ($puntos as $punto) {
    $guardarPunto->execute($punto);
}

$db->exec(
    "CREATE TABLE IF NOT EXISTS rutas (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        fecha_ruta DATE NOT NULL,
        encuestador_id INT UNSIGNED NOT NULL,
        punto_entrega TINYINT UNSIGNED NOT NULL,
        creada_por INT UNSIGNED NOT NULL,
        creada_en DATETIME NOT NULL,
        entregada_en DATETIME NULL,
        entregada_por INT UNSIGNED NULL,
        estado ENUM('generada','entregada') NOT NULL DEFAULT 'generada',
        INDEX (fecha_ruta, estado),
        FOREIGN KEY (encuestador_id) REFERENCES usuarios(id),
        FOREIGN KEY (punto_entrega) REFERENCES puntos(comuna),
        FOREIGN KEY (creada_por) REFERENCES usuarios(id),
        FOREIGN KEY (entregada_por) REFERENCES usuarios(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
);
$db->exec(
    'CREATE TABLE IF NOT EXISTS ruta_solicitudes (
        ruta_id INT UNSIGNED NOT NULL,
        solicitud_id INT UNSIGNED NOT NULL,
        orden TINYINT UNSIGNED NOT NULL,
        PRIMARY KEY (ruta_id, solicitud_id),
        UNIQUE KEY uq_solicitud_asignada (solicitud_id),
        FOREIGN KEY (ruta_id) REFERENCES rutas(id) ON DELETE CASCADE,
        FOREIGN KEY (solicitud_id) REFERENCES solicitudes(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);

echo "Migración de entrega final completada.\n";
