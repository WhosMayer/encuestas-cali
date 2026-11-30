<?php
declare(strict_types=1);

final class Ruta
{
    public function puntos(): array
    {
        return conectar()->query('SELECT comuna, nombre, latitud, longitud FROM puntos ORDER BY comuna')->fetchAll();
    }

    public function encuestadores(): array
    {
        return conectar()->query("SELECT id, usuario FROM usuarios WHERE rol = 'encuestador' ORDER BY usuario")->fetchAll();
    }

    public function pendientes(int $limite = 100): array
    {
        $limite = max(1, min($limite, 200));
        return conectar()->query(
            "SELECT s.id, s.fecha, s.nombres, s.apellidos, s.direccion, s.zona, s.comuna,
                    s.barrio, s.corregimiento, s.latitud, s.longitud, p.nombre AS punto_nombre,
                    DATEDIFF(CURRENT_DATE, DATE(s.fecha)) AS dias_espera
             FROM solicitudes s
             JOIN puntos p ON p.comuna = s.punto
             LEFT JOIN ruta_solicitudes rs ON rs.solicitud_id = s.id
             WHERE rs.solicitud_id IS NULL
             ORDER BY s.fecha ASC, s.id ASC LIMIT $limite"
        )->fetchAll();
    }

    public function crear(array $solicitudes, int $encuestador, int $punto, string $fecha, int $creador): int
    {
        $db = conectar();
        $db->beginTransaction();
        try {
            $consultaUsuario = $db->prepare("SELECT 1 FROM usuarios WHERE id = ? AND rol = 'encuestador'");
            $consultaUsuario->execute([$encuestador]);
            $consultaPunto = $db->prepare('SELECT 1 FROM puntos WHERE comuna = ?');
            $consultaPunto->execute([$punto]);
            if (!$consultaUsuario->fetchColumn() || !$consultaPunto->fetchColumn()) {
                throw new DomainException('Selecciona un encuestador y un punto de entrega válidos.');
            }

            $marcas = implode(',', array_fill(0, count($solicitudes), '?'));
            $disponibles = $db->prepare(
                "SELECT s.id FROM solicitudes s
                 LEFT JOIN ruta_solicitudes rs ON rs.solicitud_id = s.id
                 WHERE s.id IN ($marcas) AND rs.solicitud_id IS NULL FOR UPDATE"
            );
            $disponibles->execute($solicitudes);
            $idsDisponibles = array_map('intval', $disponibles->fetchAll(PDO::FETCH_COLUMN));
            if (count($idsDisponibles) !== count($solicitudes)) {
                throw new DomainException('Una de las solicitudes ya fue asignada. Actualiza la página e inténtalo de nuevo.');
            }

            $crear = $db->prepare(
                'INSERT INTO rutas (fecha_ruta, encuestador_id, punto_entrega, creada_por, creada_en)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $crear->execute([$fecha, $encuestador, $punto, $creador, date('Y-m-d H:i:s')]);
            $rutaId = (int) $db->lastInsertId();
            $asignar = $db->prepare('INSERT INTO ruta_solicitudes (ruta_id, solicitud_id, orden) VALUES (?, ?, ?)');
            foreach ($solicitudes as $indice => $solicitudId) {
                $asignar->execute([$rutaId, $solicitudId, $indice + 1]);
            }
            $db->commit();
            return $rutaId;
        } catch (Throwable $error) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $error;
        }
    }

    public function listar(): array
    {
        return conectar()->query(
            "SELECT r.id, r.fecha_ruta, r.estado, r.creada_en, r.entregada_en,
                    u.usuario AS encuestador, p.nombre AS punto_nombre, COUNT(rs.solicitud_id) AS total
             FROM rutas r
             JOIN usuarios u ON u.id = r.encuestador_id
             JOIN puntos p ON p.comuna = r.punto_entrega
             LEFT JOIN ruta_solicitudes rs ON rs.ruta_id = r.id
             GROUP BY r.id ORDER BY r.fecha_ruta DESC, r.id DESC"
        )->fetchAll();
    }

    public function delPunto(int $punto): array
    {
        $consulta = conectar()->prepare(
            "SELECT r.id, r.fecha_ruta, r.estado, r.creada_en, r.entregada_en,
                    u.usuario AS encuestador, p.nombre AS punto_nombre, COUNT(rs.solicitud_id) AS total
             FROM rutas r JOIN usuarios u ON u.id = r.encuestador_id
             JOIN puntos p ON p.comuna = r.punto_entrega
             LEFT JOIN ruta_solicitudes rs ON rs.ruta_id = r.id
             WHERE r.punto_entrega = ? GROUP BY r.id ORDER BY r.fecha_ruta DESC, r.id DESC"
        );
        $consulta->execute([$punto]);
        return $consulta->fetchAll();
    }

    public function delEncuestador(int $encuestador): array
    {
        $consulta = conectar()->prepare(
            "SELECT r.id, r.fecha_ruta, r.estado, r.creada_en, r.entregada_en,
                    u.usuario AS encuestador, p.nombre AS punto_nombre, COUNT(rs.solicitud_id) AS total,
                    COUNT(e.id) AS diligenciadas
             FROM rutas r JOIN usuarios u ON u.id = r.encuestador_id
             JOIN puntos p ON p.comuna = r.punto_entrega
             LEFT JOIN ruta_solicitudes rs ON rs.ruta_id = r.id
             LEFT JOIN encuestas e ON e.solicitud_id = rs.solicitud_id
             WHERE r.encuestador_id = ? GROUP BY r.id ORDER BY r.fecha_ruta DESC, r.id DESC"
        );
        $consulta->execute([$encuestador]);
        return $consulta->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $db = conectar();
        $consulta = $db->prepare(
            "SELECT r.*, u.usuario AS encuestador, p.nombre AS punto_nombre,
                    c.usuario AS creador, e.usuario AS entregado_por_nombre
             FROM rutas r JOIN usuarios u ON u.id = r.encuestador_id
             JOIN puntos p ON p.comuna = r.punto_entrega
             JOIN usuarios c ON c.id = r.creada_por
             LEFT JOIN usuarios e ON e.id = r.entregada_por WHERE r.id = ?"
        );
        $consulta->execute([$id]);
        $ruta = $consulta->fetch();
        if (!$ruta) {
            return null;
        }
        $items = $db->prepare(
            "SELECT rs.orden, s.id, s.nombres, s.apellidos, s.celular, s.direccion, s.zona,
                    s.comuna, s.barrio, s.corregimiento, s.latitud, s.longitud, e.estado AS encuesta_estado
             FROM ruta_solicitudes rs JOIN solicitudes s ON s.id = rs.solicitud_id
             LEFT JOIN encuestas e ON e.solicitud_id = s.id
             WHERE rs.ruta_id = ? ORDER BY rs.orden"
        );
        $items->execute([$id]);
        $ruta['solicitudes'] = $items->fetchAll();
        return $ruta;
    }

    public function marcarEntregada(int $id, int $punto, int $usuario): bool
    {
        $consulta = conectar()->prepare(
            "UPDATE rutas SET estado = 'entregada', entregada_en = ?, entregada_por = ?
             WHERE id = ? AND punto_entrega = ? AND estado = 'generada'"
        );
        $consulta->execute([date('Y-m-d H:i:s'), $usuario, $id, $punto]);
        return $consulta->rowCount() === 1;
    }
}
