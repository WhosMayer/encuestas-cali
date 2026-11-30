<?php
$valor = static fn (string $campo): string => (string) ($datos[$campo] ?? '');
$invalido = static fn (string $campo): string => isset($errores[$campo])
    ? 'aria-invalid="true" aria-describedby="' . $campo . '-error"' : '';
$errorCampo = static fn (string $campo): string => isset($errores[$campo])
    ? '<small class="mensaje-campo" id="' . $campo . '-error">' . e($errores[$campo]) . '</small>' : '';
$fechasMenores = $datos['nacimiento_menores'] ?? [];
$sector = $contexto['zona'] === 'rural'
    ? 'Corregimiento ' . $contexto['corregimiento']
    : 'Comuna ' . $contexto['comuna'] . ' · ' . $contexto['barrio'];
$hoy = date('Y-m-d');
?>
<div class="cabecera-pagina">
    <div>
        <p class="miga">Mis rutas <span>/</span> Hoja #<?= e($contexto['ruta_id']) ?> <span>/</span> Radicado #<?= e($contexto['id']) ?></p>
        <h1>Encuesta domiciliaria</h1>
        <p>Todas las preguntas son obligatorias. Al enviarla pasa a revisión de calidad.</p>
    </div>
    <span class="punto-badge">Encuestador: <?= e($usuario['usuario']) ?></span>
</div>

<section class="resumen-grid ruta-resumen">
    <article class="resumen-card"><small>Solicitante</small><strong><?= e($contexto['nombres'] . ' ' . $contexto['apellidos']) ?></strong></article>
    <article class="resumen-card"><small>Dirección</small><strong><?= e($contexto['direccion']) ?></strong></article>
    <article class="resumen-card"><small>Sector</small><strong><?= e($sector) ?></strong></article>
    <article class="resumen-card"><small>Celular</small><strong><?= e($contexto['celular']) ?></strong></article>
</section>

<form method="post" class="formulario-solicitud" autocomplete="off">
    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
    <input type="hidden" name="solicitud_id" value="<?= e($contexto['id']) ?>">

    <section class="form-section">
        <div class="section-heading">
            <span>1</span>
            <div><h2>Jefe de hogar</h2><p>Confirma los datos con un documento de identidad.</p></div>
        </div>
        <div class="campos">
            <label>Nombre completo
                <input id="nombre_jefe" name="nombre_jefe" value="<?= e($valor('nombre_jefe')) ?>" maxlength="160" required <?= $invalido('nombre_jefe') ?>>
                <?= $errorCampo('nombre_jefe') ?>
            </label>
            <label>Número de documento
                <input id="documento_jefe" name="documento_jefe" value="<?= e($valor('documento_jefe')) ?>" inputmode="numeric" pattern="\d{5,12}" maxlength="12" required <?= $invalido('documento_jefe') ?>>
                <?= $errorCampo('documento_jefe') ?>
            </label>
            <label>Fecha de nacimiento
                <input id="nacimiento_jefe" type="date" name="nacimiento_jefe" value="<?= e($valor('nacimiento_jefe')) ?>" max="<?= e($hoy) ?>" required <?= $invalido('nacimiento_jefe') ?>>
                <?= $errorCampo('nacimiento_jefe') ?>
            </label>
        </div>
    </section>

    <section class="form-section">
        <div class="section-heading">
            <span>2</span>
            <div><h2>Composición del hogar</h2><p>La edad de cada menor se calcula con su fecha de nacimiento.</p></div>
        </div>
        <div class="campos">
            <label>Personas que viven en el hogar
                <input id="personas_hogar" type="number" name="personas_hogar" min="1" max="20" value="<?= e($valor('personas_hogar')) ?>" required <?= $invalido('personas_hogar') ?>>
                <?= $errorCampo('personas_hogar') ?>
            </label>
            <label>Menores de 18 años
                <input id="menores" type="number" name="menores" min="0" max="19" value="<?= e($valor('menores')) ?>" required <?= $invalido('menores') ?>>
                <?= $errorCampo('menores') ?>
            </label>
        </div>
        <div class="lista-menores" id="lista-menores" data-hoy="<?= e($hoy) ?>">
            <?php foreach ($fechasMenores as $indice => $fecha): ?>
                <label>Fecha de nacimiento del menor <?= $indice + 1 ?>
                    <input type="date" name="nacimiento_menores[]" value="<?= e($fecha) ?>" max="<?= e($hoy) ?>" required>
                </label>
            <?php endforeach; ?>
        </div>
        <span id="nacimiento_menores"></span><?= $errorCampo('nacimiento_menores') ?>
    </section>

    <section class="form-section">
        <div class="section-heading">
            <span>3</span>
            <div><h2>Vivienda e ingresos</h2><p>Información para el estudio del beneficio.</p></div>
        </div>
        <div class="campos">
            <label>Tipo de vivienda
                <select id="vivienda" name="vivienda" required <?= $invalido('vivienda') ?>>
                    <option value="">Selecciona</option>
                    <?php foreach (TIPOS_VIVIENDA as $clave => $nombre): ?>
                        <option value="<?= e($clave) ?>" <?= $valor('vivienda') === $clave ? 'selected' : '' ?>><?= e($nombre) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= $errorCampo('vivienda') ?>
            </label>
            <label>Estrato
                <select id="estrato" name="estrato" required <?= $invalido('estrato') ?>>
                    <option value="">Selecciona</option>
                    <?php for ($n = 1; $n <= 6; $n++): ?>
                        <option value="<?= $n ?>" <?= $valor('estrato') === (string) $n ? 'selected' : '' ?>>Estrato <?= $n ?></option>
                    <?php endfor; ?>
                </select>
                <?= $errorCampo('estrato') ?>
            </label>
            <label>Ocupación del jefe de hogar
                <select id="ocupacion" name="ocupacion" required <?= $invalido('ocupacion') ?>>
                    <option value="">Selecciona</option>
                    <?php foreach (OCUPACIONES as $clave => $nombre): ?>
                        <option value="<?= e($clave) ?>" <?= $valor('ocupacion') === $clave ? 'selected' : '' ?>><?= e($nombre) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= $errorCampo('ocupacion') ?>
            </label>
            <label>Ingresos mensuales del hogar (pesos)
                <input id="ingresos" type="number" name="ingresos" min="0" max="100000000" step="1" value="<?= e($valor('ingresos')) ?>" placeholder="Ej. 1500000" required <?= $invalido('ingresos') ?>>
                <?= $errorCampo('ingresos') ?>
            </label>
        </div>
        <label class="bloque-separado">Observaciones de la visita (opcional)
            <textarea id="observaciones" name="observaciones" maxlength="500" rows="3" <?= $invalido('observaciones') ?>><?= e($valor('observaciones')) ?></textarea>
            <?= $errorCampo('observaciones') ?>
        </label>
    </section>

    <div class="form-actions">
        <a class="boton-secundario" href="?vista=ruta&amp;id=<?= e($contexto['ruta_id']) ?>">Volver a la hoja</a>
        <button class="boton-principal" name="accion" value="guardar-encuesta">Enviar a calidad</button>
    </div>
</form>
