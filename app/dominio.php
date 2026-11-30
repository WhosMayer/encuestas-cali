<?php
declare(strict_types=1);

const ROLES = ['administrador', 'ventanilla', 'encuestador', 'calidad', 'enrutador'];
function territorio(): array
{
    static $catalogo;
    return $catalogo ??= json_decode(file_get_contents(__DIR__ . '/territorio.json'), true, 512, JSON_THROW_ON_ERROR);
}

function normalizarDireccion(string $direccion): string
{
    $direccion = mb_strtolower(trim($direccion), 'UTF-8');
    $direccion = strtr($direccion, [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
        'ü' => 'u', 'ñ' => 'n',
    ]);
    return preg_replace('/[^a-z0-9]+/', '', $direccion) ?? '';
}

function hashDireccion(string $direccion): string
{
    return hash('sha256', normalizarDireccion($direccion));
}

function validarSolicitud(array $entrada): array
{
    $datos = [];
    $errores = [];
    foreach (['nombres', 'apellidos', 'celular', 'direccion', 'zona', 'comuna', 'barrio', 'corregimiento', 'latitud', 'longitud'] as $campo) {
        $datos[$campo] = is_string($entrada[$campo] ?? null) ? trim($entrada[$campo]) : '';
    }

    foreach (['nombres', 'apellidos', 'direccion'] as $campo) {
        if ($datos[$campo] === '' || mb_strlen($datos[$campo]) > 160) {
            $errores[$campo] = 'Escribe un valor de hasta 160 caracteres.';
        }
    }

    if (!preg_match('/^\d{10}$/D', $datos['celular'])) {
        $errores['celular'] = 'Escribe los diez dígitos del celular.';
    }

    if ($datos['zona'] === 'urbana') {
        $datos['corregimiento'] = null;
        $barrios = territorio()['barrios'][$datos['comuna']] ?? [];
        if (!$barrios) {
            $errores['comuna'] = 'Selecciona una comuna de Cali.';
        }
        if (!in_array($datos['barrio'], $barrios, true)) {
            $errores['barrio'] = 'Selecciona un barrio de la comuna elegida.';
        }
    } elseif ($datos['zona'] === 'rural') {
        $datos['comuna'] = $datos['barrio'] = null;
        if (!in_array($datos['corregimiento'], territorio()['corregimientos'], true)) {
            $errores['corregimiento'] = 'Selecciona un corregimiento de Cali.';
        }
    } else {
        $errores['zona'] = 'Selecciona una zona.';
    }

    foreach (['latitud' => 90, 'longitud' => 180] as $campo => $limite) {
        if (!is_numeric($datos[$campo]) || abs((float) $datos[$campo]) > $limite) {
            $errores[$campo] = 'Marca la ubicación en el mapa o introduce una coordenada válida.';
        }
    }
    return [$datos, $errores];
}

function limitesDia(string $fecha): ?array
{
    $dia = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha, new DateTimeZone('America/Bogota'));
    if (!$dia || $dia->format('Y-m-d') !== $fecha) {
        return null;
    }
    return [$dia->format('Y-m-d H:i:s'), $dia->modify('+1 day')->format('Y-m-d H:i:s')];
}

function validarCargaRuta(mixed $seleccion): array
{
    if (!is_array($seleccion)) {
        return [[], 'Selecciona al menos una solicitud.'];
    }
    $ids = array_values(array_unique(array_filter(array_map(
        static fn (mixed $id): int => filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0,
        $seleccion
    ))));
    if (!$ids) {
        return [[], 'Selecciona al menos una solicitud.'];
    }
    if (count($ids) > 20) {
        return [[], 'Una hoja de ruta admite máximo 20 encuestas.'];
    }
    return [$ids, ''];
}

const TIPOS_VIVIENDA = ['propia' => 'Propia', 'arriendo' => 'Arriendo', 'familiar' => 'Familiar', 'otra' => 'Otra'];
const OCUPACIONES = [
    'empleado' => 'Empleado', 'independiente' => 'Independiente', 'desempleado' => 'Desempleado',
    'pensionado' => 'Pensionado', 'hogar' => 'Labores del hogar',
];
const RESULTADOS_CALIDAD = ['apto' => 'Apto', 'no_apto' => 'No apto'];

function fechaEstricta(string $fecha): ?DateTimeImmutable
{
    $dia = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha, new DateTimeZone('America/Bogota'));
    return $dia && $dia->format('Y-m-d') === $fecha ? $dia : null;
}

function edadEn(string $nacimiento, string $referencia): int
{
    return (new DateTimeImmutable($nacimiento))->diff(new DateTimeImmutable(substr($referencia, 0, 10)))->y;
}

/**
 * Valida la encuesta domiciliaria. Todas las preguntas son obligatorias y las
 * edades se calculan a partir de las fechas, así no pueden quedar incoherentes.
 */
function validarEncuesta(array $entrada, string $hoy): array
{
    $texto = static fn (string $campo): string => is_string($entrada[$campo] ?? null) ? trim($entrada[$campo]) : '';
    $entero = static fn (string $campo, int $min, int $max): ?int =>
        filter_var($texto($campo), FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]) === false
            ? null : (int) $texto($campo);

    $datos = [
        'nombre_jefe' => $texto('nombre_jefe'),
        'documento_jefe' => $texto('documento_jefe'),
        'nacimiento_jefe' => $texto('nacimiento_jefe'),
        'personas_hogar' => $entero('personas_hogar', 1, 20),
        'menores' => $entero('menores', 0, 19),
        'nacimiento_menores' => [],
        'vivienda' => $texto('vivienda'),
        'estrato' => $entero('estrato', 1, 6),
        'ocupacion' => $texto('ocupacion'),
        'ingresos' => $entero('ingresos', 0, 100000000),
        'observaciones' => $texto('observaciones'),
    ];
    $errores = [];

    if ($datos['nombre_jefe'] === '' || mb_strlen($datos['nombre_jefe']) > 160) {
        $errores['nombre_jefe'] = 'Escribe el nombre del jefe de hogar.';
    }
    if (!preg_match('/^\d{5,12}$/D', $datos['documento_jefe'])) {
        $errores['documento_jefe'] = 'Escribe el documento del jefe de hogar (5 a 12 dígitos).';
    }
    $jefe = fechaEstricta($datos['nacimiento_jefe']);
    if (!$jefe || $datos['nacimiento_jefe'] > $hoy) {
        $errores['nacimiento_jefe'] = 'Escribe una fecha de nacimiento válida para el jefe de hogar.';
    } elseif (edadEn($datos['nacimiento_jefe'], $hoy) < 18) {
        $errores['nacimiento_jefe'] = 'El jefe de hogar debe ser mayor de edad.';
    } elseif (edadEn($datos['nacimiento_jefe'], $hoy) > 110) {
        $errores['nacimiento_jefe'] = 'Revisa la fecha de nacimiento del jefe de hogar.';
    }

    if ($datos['personas_hogar'] === null) {
        $errores['personas_hogar'] = 'Indica cuántas personas viven en el hogar (1 a 20).';
    }
    if ($datos['menores'] === null) {
        $errores['menores'] = 'Indica cuántos menores de edad viven en el hogar.';
    } elseif ($datos['personas_hogar'] !== null && $datos['menores'] >= $datos['personas_hogar']) {
        $errores['menores'] = 'Los menores deben ser menos que las personas del hogar, porque el jefe de hogar es adulto.';
    }

    $fechasMenores = is_array($entrada['nacimiento_menores'] ?? null) ? array_values($entrada['nacimiento_menores']) : [];
    foreach ($fechasMenores as $fecha) {
        $datos['nacimiento_menores'][] = is_string($fecha) ? trim($fecha) : '';
    }
    if ($datos['menores'] !== null && !isset($errores['menores'])) {
        if (count($datos['nacimiento_menores']) !== $datos['menores']) {
            $errores['nacimiento_menores'] = 'Escribe la fecha de nacimiento de cada menor.';
        } else {
            foreach ($datos['nacimiento_menores'] as $indice => $fecha) {
                $numero = $indice + 1;
                if (!fechaEstricta($fecha) || $fecha > $hoy) {
                    $errores['nacimiento_menores'] = "La fecha de nacimiento del menor $numero no es válida.";
                    break;
                }
                if (edadEn($fecha, $hoy) >= 18) {
                    $errores['nacimiento_menores'] = "El menor $numero tendría " . edadEn($fecha, $hoy) . ' años; revisa la fecha.';
                    break;
                }
            }
        }
    }

    if (!isset(TIPOS_VIVIENDA[$datos['vivienda']])) {
        $errores['vivienda'] = 'Selecciona el tipo de vivienda.';
    }
    if ($datos['estrato'] === null) {
        $errores['estrato'] = 'Selecciona el estrato (1 a 6).';
    }
    if (!isset(OCUPACIONES[$datos['ocupacion']])) {
        $errores['ocupacion'] = 'Selecciona la ocupación del jefe de hogar.';
    }
    if ($datos['ingresos'] === null) {
        $errores['ingresos'] = 'Escribe los ingresos mensuales del hogar en pesos, sin puntos.';
    }
    if (mb_strlen($datos['observaciones']) > 500) {
        $errores['observaciones'] = 'Las observaciones admiten hasta 500 caracteres.';
    }
    $datos['observaciones'] = $datos['observaciones'] === '' ? null : $datos['observaciones'];

    return [$datos, $errores];
}

function validarCalificacion(array $entrada): array
{
    $resultado = is_string($entrada['resultado'] ?? null) ? $entrada['resultado'] : '';
    $observacion = is_string($entrada['observacion_calidad'] ?? null) ? trim($entrada['observacion_calidad']) : '';
    if (!isset(RESULTADOS_CALIDAD[$resultado])) {
        return [[], 'Selecciona si la encuesta es apta o no apta.'];
    }
    if ($resultado === 'no_apto' && $observacion === '') {
        return [[], 'Explica en la observación por qué la encuesta no es apta.'];
    }
    if (mb_strlen($observacion) > 500) {
        return [[], 'La observación admite hasta 500 caracteres.'];
    }
    return [['resultado' => $resultado, 'observacion' => $observacion === '' ? null : $observacion], ''];
}

/**
 * Revisiones automáticas que apoyan a calidad: corresponden a los errores
 * frecuentes del formato impreso descritos por la empresa.
 */
function verificarEncuesta(array $encuesta): array
{
    $referencia = substr((string) $encuesta['realizada_en'], 0, 10);
    $sectorOk = $encuesta['zona'] === 'rural'
        ? in_array($encuesta['corregimiento'], territorio()['corregimientos'], true)
        : in_array($encuesta['barrio'], territorio()['barrios'][(string) $encuesta['comuna']] ?? [], true);
    $menoresOk = count($encuesta['menores_lista']) === (int) $encuesta['menores'];
    foreach ($encuesta['menores_lista'] as $menor) {
        $menoresOk = $menoresOk && edadEn($menor['fecha_nacimiento'], $referencia) < 18;
    }
    $completa = true;
    foreach (['nombre_jefe', 'documento_jefe', 'nacimiento_jefe', 'personas_hogar', 'vivienda', 'estrato', 'ocupacion', 'ingresos'] as $campo) {
        $completa = $completa && ($encuesta[$campo] ?? '') !== '' && $encuesta[$campo] !== null;
    }

    return [
        ['Encuestador identificado', ($encuesta['encuestador'] ?? '') !== '', 'Registrada por ' . ($encuesta['encuestador'] ?: 'nadie')],
        ['Barrio o corregimiento de Cali', $sectorOk, $encuesta['zona'] === 'rural'
            ? 'Corregimiento ' . $encuesta['corregimiento']
            : 'Barrio ' . $encuesta['barrio'] . ' en la comuna ' . $encuesta['comuna']],
        ['Jefe de hogar mayor de edad', edadEn($encuesta['nacimiento_jefe'], $referencia) >= 18,
            edadEn($encuesta['nacimiento_jefe'], $referencia) . ' años al momento de la visita'],
        ['Edades de los menores coherentes', $menoresOk, (int) $encuesta['menores'] . ' menores con fecha de nacimiento'],
        ['Preguntas respondidas', $completa, $completa ? 'Todas las preguntas obligatorias tienen respuesta' : 'Hay preguntas sin respuesta'],
    ];
}

function fechaRutaValida(string $fecha): bool
{
    $dia = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha, new DateTimeZone('America/Bogota'));
    return $dia !== false && $dia->format('Y-m-d') === $fecha && $fecha >= date('Y-m-d');
}
