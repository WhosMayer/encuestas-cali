<?php
declare(strict_types=1);

final class Dashboard
{
    public function resumen(): array
    {
        $db = conectar();
        return [
            'solicitudes' => (int) $db->query('SELECT COUNT(*) FROM solicitudes')->fetchColumn(),
            'pendientes' => (int) $db->query(
                'SELECT COUNT(*) FROM solicitudes s LEFT JOIN ruta_solicitudes rs ON rs.solicitud_id = s.id WHERE rs.solicitud_id IS NULL'
            )->fetchColumn(),
            'rutas' => (int) $db->query('SELECT COUNT(*) FROM rutas')->fetchColumn(),
            'entregadas' => (int) $db->query("SELECT COUNT(*) FROM rutas WHERE estado = 'entregada'")->fetchColumn(),
            'vencidas' => (int) $db->query(
                'SELECT COUNT(*) FROM solicitudes s LEFT JOIN ruta_solicitudes rs ON rs.solicitud_id = s.id
                 WHERE rs.solicitud_id IS NULL AND DATEDIFF(CURRENT_DATE, DATE(s.fecha)) > 15'
            )->fetchColumn(),
            'encuestadores' => (int) $db->query("SELECT COUNT(*) FROM usuarios WHERE rol = 'encuestador'")->fetchColumn(),
            'urbanas' => (int) $db->query("SELECT COUNT(*) FROM solicitudes WHERE zona = 'urbana'")->fetchColumn(),
            'rurales' => (int) $db->query("SELECT COUNT(*) FROM solicitudes WHERE zona = 'rural'")->fetchColumn(),
            'encuestas' => (int) $db->query('SELECT COUNT(*) FROM encuestas')->fetchColumn(),
            'en_revision' => (int) $db->query("SELECT COUNT(*) FROM encuestas WHERE estado = 'pendiente'")->fetchColumn(),
            'aptas' => (int) $db->query("SELECT COUNT(*) FROM encuestas WHERE estado = 'apto'")->fetchColumn(),
            'no_aptas' => (int) $db->query("SELECT COUNT(*) FROM encuestas WHERE estado = 'no_apto'")->fetchColumn(),
            // Resultados publicados dentro de los 15 días calendario desde la radicación.
            'a_tiempo' => (int) $db->query(
                "SELECT COUNT(*) FROM encuestas e JOIN solicitudes s ON s.id = e.solicitud_id
                 WHERE e.estado <> 'pendiente' AND DATEDIFF(DATE(e.revisada_en), DATE(s.fecha)) <= 15"
            )->fetchColumn(),
        ];
    }

    public function porPunto(): array
    {
        return conectar()->query(
            'SELECT p.comuna, p.nombre, p.latitud, p.longitud, COUNT(s.id) AS solicitudes
             FROM puntos p LEFT JOIN solicitudes s ON s.punto = p.comuna
             GROUP BY p.comuna ORDER BY p.comuna'
        )->fetchAll();
    }
}
