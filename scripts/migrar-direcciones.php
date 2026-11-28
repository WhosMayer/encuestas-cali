<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/dominio.php';

$db = conectar();
$columna = $db->query("SHOW COLUMNS FROM solicitudes LIKE 'direccion_hash'")->fetch();
if (!$columna) {
    $db->exec('ALTER TABLE solicitudes ADD COLUMN direccion_hash CHAR(64) NULL AFTER direccion');
}

$actualizar = $db->prepare('UPDATE solicitudes SET direccion_hash = ? WHERE id = ?');
$vistos = [];
$duplicadas = 0;
foreach ($db->query('SELECT id, direccion FROM solicitudes ORDER BY id') as $solicitud) {
    $hash = hashDireccion($solicitud['direccion']);
    if (isset($vistos[$hash])) {
        $actualizar->execute([null, $solicitud['id']]);
        $duplicadas++;
        continue;
    }
    $vistos[$hash] = true;
    $actualizar->execute([$hash, $solicitud['id']]);
}

$indice = $db->query(
    "SELECT 1 FROM information_schema.statistics
     WHERE table_schema = DATABASE() AND table_name = 'solicitudes'
       AND index_name = 'uq_solicitudes_direccion_hash'"
)->fetchColumn();
if (!$indice) {
    $db->exec('CREATE UNIQUE INDEX uq_solicitudes_direccion_hash ON solicitudes (direccion_hash)');
}

echo "Migración terminada. Registros históricos repetidos conservados: $duplicadas.\n";
