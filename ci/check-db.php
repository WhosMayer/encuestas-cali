<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/dominio.php';
require __DIR__ . '/../app/Models/Solicitud.php';
require __DIR__ . '/../app/Models/Ruta.php';
require __DIR__ . '/../app/Models/Encuesta.php';

$db = conectar();
$solicitudId = 0;
$rutaId = 0;
$encuestaId = 0;

function asegurar(bool $condicion, string $mensaje): void
{
    if (!$condicion) {
        throw new RuntimeException($mensaje);
    }
    echo "OK DB: $mensaje\n";
}

try {
    $usuarios = [];
    foreach ($db->query("SELECT id, usuario, rol, punto FROM usuarios WHERE usuario IN ('ventanilla','encuestador','calidad','enrutador')") as $fila) {
        $usuarios[$fila['usuario']] = $fila;
    }
    asegurar(count($usuarios) === 4, 'existen los cuatro perfiles operativos');

    $direccion = 'Calle Prueba Integracion ' . date('YmdHis') . '-' . random_int(1000, 9999);
    [$solicitud, $errores] = validarSolicitud([
        'nombres' => 'Prueba', 'apellidos' => 'Integracion', 'celular' => '3000000000',
        'direccion' => $direccion, 'zona' => 'urbana', 'comuna' => '17', 'barrio' => 'Caney',
        'corregimiento' => '', 'latitud' => '3.383000', 'longitud' => '-76.535000',
    ]);
    asegurar($errores === [], 'la solicitud ficticia supera las validaciones');

    $solicitudId = (int) (new Solicitud())->guardar($solicitud, $usuarios['ventanilla']);
    asegurar($solicitudId > 0, 'la ventanilla radica la solicitud');
    asegurar((new Solicitud())->existeDireccion('  ' . mb_strtoupper($direccion) . '  '), 'el control reconoce la dirección equivalente');

    [$seleccion, $errorCarga] = validarCargaRuta([$solicitudId]);
    asegurar($errorCarga === '' && $seleccion === [$solicitudId], 'la solicitud puede integrar una hoja de ruta');
    $rutaId = (new Ruta())->crear($seleccion, (int) $usuarios['encuestador']['id'], 17, date('Y-m-d'), (int) $usuarios['enrutador']['id']);
    asegurar($rutaId > 0, 'el enrutador crea la hoja de ruta');
    asegurar((new Ruta())->marcarEntregada($rutaId, 17, (int) $usuarios['ventanilla']['id']), 'la ventanilla entrega la hoja de ruta');

    $contexto = (new Encuesta())->contexto($solicitudId, (int) $usuarios['encuestador']['id']);
    asegurar(($contexto['ruta_estado'] ?? '') === 'entregada', 'el encuestador recibe la solicitud asignada');
    [$encuesta, $erroresEncuesta] = validarEncuesta([
        'nombre_jefe' => 'Persona Ficticia', 'documento_jefe' => '100000001',
        'nacimiento_jefe' => '1990-01-01', 'personas_hogar' => '2', 'menores' => '0',
        'nacimiento_menores' => [], 'vivienda' => 'arriendo', 'estrato' => '3',
        'ocupacion' => 'empleado', 'ingresos' => '1800000',
        'observaciones' => 'Registro temporal de verificación integral.',
    ], date('Y-m-d'));
    asegurar($erroresEncuesta === [], 'la encuesta ficticia supera las validaciones');
    $encuestaId = (new Encuesta())->guardar($encuesta, $solicitudId, (int) $usuarios['encuestador']['id']);
    asegurar($encuestaId > 0, 'el encuestador guarda la encuesta digital');

    $detalle = (new Encuesta())->buscar($encuestaId);
    $verificaciones = $detalle === null ? [] : verificarEncuesta($detalle);
    $fallos = array_values(array_filter($verificaciones, static fn (array $fila): bool => !$fila[1]));
    if ($fallos !== []) {
        echo 'DETALLE DB: ' . implode(' | ', array_map(static fn (array $fila): string => $fila[0] . ': ' . $fila[2], $fallos)) . "\n";
    }
    asegurar($detalle !== null && $fallos === [], 'la revisión automática no encuentra inconsistencias');
    [$calificacion, $errorCalidad] = validarCalificacion(['resultado' => 'apto', 'observacion_calidad' => '']);
    asegurar($errorCalidad === '' && (new Encuesta())->calificar($encuestaId, $calificacion['resultado'], $calificacion['observacion'], (int) $usuarios['calidad']['id']), 'calidad publica el resultado apto');
    asegurar(((new Encuesta())->buscar($encuestaId)['estado'] ?? '') === 'apto', 'el resultado final queda persistido');

    echo "RESULTADO DB: FLUJO COMPLETO APROBADO\n";
} catch (Throwable $error) {
    fwrite(STDERR, "ERROR DB: {$error->getMessage()}\n");
    $salida = 1;
} finally {
    if ($encuestaId > 0) {
        $borrar = $db->prepare('DELETE FROM encuestas WHERE id = ?');
        $borrar->execute([$encuestaId]);
    }
    if ($rutaId > 0) {
        $borrar = $db->prepare('DELETE FROM rutas WHERE id = ?');
        $borrar->execute([$rutaId]);
    }
    if ($solicitudId > 0) {
        $borrar = $db->prepare('DELETE FROM solicitudes WHERE id = ?');
        $borrar->execute([$solicitudId]);
    }
    echo "LIMPIEZA DB: datos ficticios eliminados\n";
}

exit($salida ?? 0);
