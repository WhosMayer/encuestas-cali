<?php
declare(strict_types=1);

final class Encuesta
{
    /** Solicitud de una hoja del encuestador, con el estado de la hoja y de su encuesta. */
    public function contexto(int $solicitud, int $encuestador): ?array
    {
        $consulta = conectar()->prepare(
            'SELECT s.id, s.fecha, s.nombres, s.apellidos, s.celular, s.direccion, s.zona, s.comuna, s.barrio,
                    s.corregimiento, r.id AS ruta_id, r.estado AS ruta_estado, e.id AS encuesta_id
             FROM ruta_solicitudes rs
             JOIN rutas r ON r.id = rs.ruta_id
             JOIN solicitudes s ON s.id = rs.solicitud_id
             LEFT JOIN encuestas e ON e.solicitud_id = s.id
             WHERE s.id = ? AND r.encuestador_id = ?'
        );
        $consulta->execute([$solicitud, $encuestador]);
        return $consulta->fetch() ?: null;
    }

    public function guardar(array $datos, int $solicitud, int $encuestador): int
    {
        $db = conectar();
        $db->beginTransaction();
        try {
            $crear = $db->prepare(
                'INSERT INTO encuestas (solicitud_id, encuestador_id, realizada_en, nombre_jefe, documento_jefe,
                     nacimiento_jefe, personas_hogar, menores, vivienda, estrato, ocupacion, ingresos, observaciones)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $crear->execute([
                $solicitud, $encuestador, date('Y-m-d H:i:s'), $datos['nombre_jefe'], $datos['documento_jefe'],
                $datos['nacimiento_jefe'], $datos['personas_hogar'], $datos['menores'], $datos['vivienda'],
                $datos['estrato'], $datos['ocupacion'], $datos['ingresos'], $datos['observaciones'],
            ]);
            $id = (int) $db->lastInsertId();
            $menor = $db->prepare('INSERT INTO encuesta_menores (encuesta_id, orden, fecha_nacimiento) VALUES (?, ?, ?)');
            foreach ($datos['nacimiento_menores'] as $indice => $fecha) {
                $menor->execute([$id, $indice + 1, $fecha]);
            }
            $db->commit();
            return $id;
        } catch (PDOException $error) {
            $db->rollBack();
            if ($error->getCode() === '23000') {
                throw new DomainException('Esta solicitud ya tiene una encuesta registrada.');
            }
            throw $error;
        }
    }

    public function listar(string $estado): array
    {
        $consulta = conectar()->prepare(
            'SELECT e.id, e.realizada_en, e.estado, e.revisada_en, e.nombre_jefe, s.id AS solicitud_id, s.fecha,
                    s.barrio, s.corregimiento, u.usuario AS encuestador,
                    DATEDIFF(COALESCE(DATE(e.revisada_en), CURRENT_DATE), DATE(s.fecha)) AS dias
             FROM encuestas e
             JOIN solicitudes s ON s.id = e.solicitud_id
             JOIN usuarios u ON u.id = e.encuestador_id
             WHERE e.estado = ?
             ORDER BY s.fecha ASC, e.id ASC'
        );
        $consulta->execute([$estado]);
        return $consulta->fetchAll();
    }

    public function conteos(): array
    {
        $conteos = ['pendiente' => 0, 'apto' => 0, 'no_apto' => 0];
        foreach (conectar()->query('SELECT estado, COUNT(*) AS total FROM encuestas GROUP BY estado') as $fila) {
            $conteos[$fila['estado']] = (int) $fila['total'];
        }
        return $conteos;
    }

    public function buscar(int $id): ?array
    {
        $db = conectar();
        $consulta = $db->prepare(
            'SELECT e.*, s.fecha, s.nombres, s.apellidos, s.celular, s.direccion, s.zona, s.comuna, s.barrio,
                    s.corregimiento, p.nombre AS punto_nombre, u.usuario AS encuestador, c.usuario AS revisor,
                    DATEDIFF(COALESCE(DATE(e.revisada_en), CURRENT_DATE), DATE(s.fecha)) AS dias
             FROM encuestas e
             JOIN solicitudes s ON s.id = e.solicitud_id
             JOIN puntos p ON p.comuna = s.punto
             JOIN usuarios u ON u.id = e.encuestador_id
             LEFT JOIN usuarios c ON c.id = e.revisada_por
             WHERE e.id = ?'
        );
        $consulta->execute([$id]);
        $encuesta = $consulta->fetch();
        if (!$encuesta) {
            return null;
        }
        $menores = $db->prepare('SELECT orden, fecha_nacimiento FROM encuesta_menores WHERE encuesta_id = ? ORDER BY orden');
        $menores->execute([$id]);
        $encuesta['menores_lista'] = $menores->fetchAll();
        return $encuesta;
    }

    /** Publica el resultado oficial; solo se puede hacer una vez. */
    public function calificar(int $id, string $resultado, ?string $observacion, int $revisor): bool
    {
        $consulta = conectar()->prepare(
            "UPDATE encuestas SET estado = ?, observacion_calidad = ?, revisada_por = ?, revisada_en = ?
             WHERE id = ? AND estado = 'pendiente'"
        );
        $consulta->execute([$resultado, $observacion, $revisor, date('Y-m-d H:i:s'), $id]);
        return $consulta->rowCount() === 1;
    }
}
