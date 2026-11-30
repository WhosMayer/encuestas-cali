<?php
declare(strict_types=1);

$archivos = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(dirname(__DIR__), FilesystemIterator::SKIP_DOTS));
foreach ($archivos as $archivo) {
    if ($archivo->getExtension() === 'php') {
        passthru(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($archivo->getPathname()), $estado);
        if ($estado !== 0) {
            exit($estado);
        }
    }
}

require dirname(__DIR__) . '/app/dominio.php';
require dirname(__DIR__) . '/app/Services/PdfSimple.php';
$entrada = [
    'nombres' => 'Persona', 'apellidos' => 'Prueba', 'celular' => '3000000000',
    'direccion' => 'Dirección ficticia', 'zona' => 'urbana', 'comuna' => '17',
    'barrio' => 'El Ingenio', 'latitud' => '3.38', 'longitud' => '-76.54',
];
[$urbana, $errores] = validarSolicitud($entrada);
[$rural, $erroresRurales] = validarSolicitud(array_replace($entrada, ['zona' => 'rural', 'corregimiento' => 'Pance']));
[, $invalidos] = validarSolicitud(array_replace($entrada, ['comuna' => '23', 'latitud' => '91', 'celular' => '123']));
[, $barrioAjeno] = validarSolicitud(array_replace($entrada, ['comuna' => '1']));
[$cargaValida, $errorCarga] = validarCargaRuta(range(1, 20));
[, $errorCargaLarga] = validarCargaRuta(range(1, 21));
$pdfPrueba = PdfSimple::crear('Prueba', ['Línea de validación']);
$visitasLargas = [];
for ($i = 1; $i <= 20; $i++) {
    $visitasLargas[] = sprintf('%02d. #%d - %s - %s', $i, $i, str_repeat('Nombre Apellido ', 6), str_repeat('Calle 10 # 20-30 ', 8));
}
$pdfLargo = PdfSimple::crear('Hoja de ruta', array_merge(array_fill(0, 8, 'Encabezado'), $visitasLargas));

$hoy = '2026-11-30';
$encuestaValida = [
    'nombre_jefe' => 'Persona Prueba', 'documento_jefe' => '1234567890', 'nacimiento_jefe' => '1980-05-10',
    'personas_hogar' => '4', 'menores' => '2', 'nacimiento_menores' => ['2015-02-01', '2020-07-15'],
    'vivienda' => 'arriendo', 'estrato' => '2', 'ocupacion' => 'independiente', 'ingresos' => '1500000',
];
[$encuestaOk, $erroresEncuesta] = validarEncuesta($encuestaValida, $hoy);
[, $menorAdulto] = validarEncuesta(array_replace($encuestaValida, ['nacimiento_menores' => ['2015-02-01', '2007-01-01']]), $hoy);
[, $jefeMenor] = validarEncuesta(array_replace($encuestaValida, ['nacimiento_jefe' => '2012-01-01']), $hoy);
[, $menoresDeMas] = validarEncuesta(array_replace($encuestaValida, ['personas_hogar' => '2']), $hoy);
[, $faltanFechas] = validarEncuesta(array_replace($encuestaValida, ['nacimiento_menores' => ['2015-02-01']]), $hoy);
[, $sinResponder] = validarEncuesta(array_replace($encuestaValida, ['ocupacion' => '', 'estrato' => '']), $hoy);
[, $noAptoSinMotivo] = validarCalificacion(['resultado' => 'no_apto', 'observacion_calidad' => ' ']);
[$aptoOk, $errorApto] = validarCalificacion(['resultado' => 'apto']);
$encuestaGuardada = $encuestaOk + [
    'realizada_en' => '2026-11-30 10:00:00', 'encuestador' => 'encuestador', 'zona' => 'urbana', 'comuna' => '17',
    'barrio' => 'El Ingenio', 'corregimiento' => null,
    'menores_lista' => [['fecha_nacimiento' => '2015-02-01'], ['fecha_nacimiento' => '2020-07-15']],
];
$verificacionOk = array_column(verificarEncuesta($encuestaGuardada), 1);
$verificacionBarrio = array_column(verificarEncuesta(array_replace($encuestaGuardada, ['comuna' => '1'])), 1);

function xrefValido(string $pdf): bool
{
    if (!preg_match('/startxref\n(\d+)\n%%EOF$/D', $pdf, $coincidencia)) {
        return false;
    }
    $tabla = substr($pdf, (int) $coincidencia[1]);
    if (!str_starts_with($tabla, 'xref') || !preg_match_all('/^(\d{10}) 00000 n $/m', $tabla, $entradas)) {
        return false;
    }
    foreach ($entradas[1] as $indice => $posicion) {
        if (!str_starts_with(substr($pdf, (int) $posicion), ($indice + 1) . ' 0 obj')) {
            return false;
        }
    }
    return true;
}
$pruebas = [
    'Solicitud urbana válida' => !$errores && $urbana['corregimiento'] === null,
    'Solicitud rural sin comuna ni barrio' => !$erroresRurales && $rural['comuna'] === null && $rural['barrio'] === null,
    'Señala coordenadas, comuna y celular inválidos' => isset($invalidos['latitud'], $invalidos['comuna'], $invalidos['celular']),
    'Rechaza un barrio de otra comuna' => isset($barrioAjeno['barrio']),
    'Cambio de mes en bitácora' => limitesDia('2026-11-30') === ['2026-11-30 00:00:00', '2026-12-01 00:00:00'],
    'Rechaza una fecha que no existe' => limitesDia('2026-11-31') === null,
    'Normaliza mayúsculas, espacios y signos de una dirección' =>
        normalizarDireccion(' CL 3A 17B - 04 ') === normalizarDireccion('cl 3a 17b-04'),
    'Genera el mismo identificador para direcciones equivalentes' =>
        hashDireccion('Carrera 10 # 20-30') === hashDireccion(' CARRERA 10 20 30 '),
    'Acepta una hoja de ruta con 20 solicitudes' => !$errorCarga && count($cargaValida) === 20,
    'Rechaza una hoja de ruta con más de 20 solicitudes' => $errorCargaLarga !== '',
    'Acepta la fecha actual para una ruta' => fechaRutaValida(date('Y-m-d')),
    'Genera un documento PDF válido' => str_starts_with($pdfPrueba, '%PDF-1.4') && str_ends_with($pdfPrueba, '%%EOF') && xrefValido($pdfPrueba),
    'El PDF de una ruta larga usa varias páginas sin perder visitas' =>
        str_contains($pdfLargo, '/Count 2') && str_contains($pdfLargo, '(20. #20 - ')
        && str_contains($pdfLargo, "P\xE1gina 2 de 2") && xrefValido($pdfLargo),
    'Acepta una encuesta completa y coherente' => !$erroresEncuesta && count($encuestaOk['nacimiento_menores']) === 2,
    'Rechaza un menor que ya cumplió 18 años' => isset($menorAdulto['nacimiento_menores']),
    'Rechaza un jefe de hogar menor de edad' => isset($jefeMenor['nacimiento_jefe']),
    'Rechaza más menores que personas del hogar' => isset($menoresDeMas['menores']),
    'Exige la fecha de nacimiento de cada menor' => isset($faltanFechas['nacimiento_menores']),
    'Rechaza preguntas sin responder' => isset($sinResponder['ocupacion'], $sinResponder['estrato']),
    'Exige observación para un resultado no apto' => $noAptoSinMotivo !== '',
    'Acepta un resultado apto' => $errorApto === '' && $aptoOk['resultado'] === 'apto',
    'Verificación de calidad sin errores en una encuesta correcta' => !in_array(false, $verificacionOk, true),
    'Verificación de calidad detecta un barrio de otra comuna' => $verificacionBarrio[1] === false,
];
foreach ($pruebas as $nombre => $ok) {
    if (!$ok) {
        fwrite(STDERR, "ERROR: $nombre\n");
        exit(1);
    }
    echo "OK: $nombre\n";
}
