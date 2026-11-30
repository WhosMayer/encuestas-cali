<?php if ($encuesta): ?>
<?php
$referencia = substr($encuesta['realizada_en'], 0, 10);
$verificaciones = verificarEncuesta($encuesta);
$todoBien = !in_array(false, array_column($verificaciones, 1), true);
$pendiente = $encuesta['estado'] === 'pendiente';
$sector = $encuesta['zona'] === 'rural'
    ? 'Corregimiento ' . $encuesta['corregimiento']
    : 'Comuna ' . $encuesta['comuna'] . ' · ' . $encuesta['barrio'];
$etiquetaEstado = ['pendiente' => 'Por revisar', 'apto' => 'Apto', 'no_apto' => 'No apto'][$encuesta['estado']];
?>
<div class="cabecera-pagina">
    <div>
        <p class="miga">Revisión de encuestas <span>/</span> Radicado #<?= e($encuesta['solicitud_id']) ?></p>
        <h1>Encuesta del radicado #<?= e($encuesta['solicitud_id']) ?></h1>
        <p>Radicada el <?= e(substr($encuesta['fecha'], 0, 10)) ?> en <?= e($encuesta['punto_nombre']) ?> ·
            <span class="dias-espera <?= (int) $encuesta['dias'] > 15 ? 'vencida' : '' ?>"><?= e($encuesta['dias']) ?> días</span></p>
    </div>
    <span class="estado-chip <?= e($encuesta['estado']) ?>"><?= e($etiquetaEstado) ?></span>
</div>

<section class="tabla-card">
    <div class="tabla-cabecera"><div><h2>Verificación automática</h2><p>Controles sobre los errores frecuentes del formato impreso.</p></div></div>
    <ul class="verificaciones">
        <?php foreach ($verificaciones as [$nombre, $ok, $detalle]): ?>
            <li class="<?= $ok ? 'ok' : 'falla' ?>">
                <span class="verificacion-icono" aria-hidden="true">
                    <?php if ($ok): ?>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m5 12 5 5L20 7"/></svg>
                    <?php else: ?>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    <?php endif; ?>
                </span>
                <div><strong><?= e($nombre) ?></strong><small><?= $ok ? 'Correcto' : 'Revisar' ?> · <?= e($detalle) ?></small></div>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="detalle-card bloque-separado">
    <div class="detalle-identidad">
        <span class="avatar-persona" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($encuesta['nombre_jefe'], 0, 1))) ?></span>
        <div><small>Jefe de hogar</small><h2><?= e($encuesta['nombre_jefe']) ?></h2><p>Documento <?= e($encuesta['documento_jefe']) ?> · <?= e(edadEn($encuesta['nacimiento_jefe'], $referencia)) ?> años</p></div>
    </div>
    <dl class="ficha">
        <div><dt>Solicitante</dt><dd><?= e($encuesta['nombres'] . ' ' . $encuesta['apellidos']) ?></dd></div>
        <div><dt>Dirección</dt><dd><?= e($encuesta['direccion']) ?></dd></div>
        <div><dt>Sector</dt><dd><?= e($sector) ?></dd></div>
        <div><dt>Personas en el hogar</dt><dd><?= e($encuesta['personas_hogar']) ?> (<?= e($encuesta['menores']) ?> menores)</dd></div>
        <div><dt>Vivienda</dt><dd><?= e(TIPOS_VIVIENDA[$encuesta['vivienda']] ?? $encuesta['vivienda']) ?> · estrato <?= e($encuesta['estrato']) ?></dd></div>
        <div><dt>Ocupación del jefe</dt><dd><?= e(OCUPACIONES[$encuesta['ocupacion']] ?? $encuesta['ocupacion']) ?></dd></div>
        <div><dt>Ingresos mensuales</dt><dd>$ <?= e(number_format((int) $encuesta['ingresos'], 0, ',', '.')) ?></dd></div>
        <div><dt>Encuestador</dt><dd><?= e($encuesta['encuestador']) ?></dd></div>
        <div><dt>Diligenciada</dt><dd><?= e(substr($encuesta['realizada_en'], 0, 16)) ?></dd></div>
    </dl>
</section>

<?php if ($encuesta['menores_lista']): ?>
    <section class="tabla-card bloque-separado">
        <div class="tabla-cabecera"><div><h2>Menores del hogar</h2><p>Edad calculada a la fecha de la visita.</p></div></div>
        <div class="tabla"><table>
            <thead><tr><th>Menor</th><th>Fecha de nacimiento</th><th>Edad</th></tr></thead>
            <tbody><?php foreach ($encuesta['menores_lista'] as $menor): ?>
                <tr><td><?= e($menor['orden']) ?></td><td><?= e($menor['fecha_nacimiento']) ?></td><td><?= e(edadEn($menor['fecha_nacimiento'], $referencia)) ?> años</td></tr>
            <?php endforeach; ?></tbody>
        </table></div>
    </section>
<?php endif; ?>

<?php if ($encuesta['observaciones']): ?>
    <section class="tabla-card bloque-separado nota-encuesta">
        <h2>Observaciones del encuestador</h2>
        <p><?= nl2br(e($encuesta['observaciones'])) ?></p>
    </section>
<?php endif; ?>

<?php if ($pendiente): ?>
    <form method="post" class="formulario-solicitud bloque-separado">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <input type="hidden" name="encuesta_id" value="<?= e($encuesta['id']) ?>">
        <section class="form-section">
            <div class="section-heading">
                <span>✓</span>
                <div><h2>Resultado oficial</h2><p><?= $todoBien
                    ? 'La verificación automática no encontró errores. Publica el resultado del estudio.'
                    : 'La verificación automática encontró puntos por revisar antes de publicar.' ?></p></div>
            </div>
            <fieldset class="opciones-resultado">
                <legend>Resultado</legend>
                <?php foreach (RESULTADOS_CALIDAD as $clave => $nombre): ?>
                    <label class="opcion-resultado <?= e($clave) ?>"><input type="radio" name="resultado" value="<?= e($clave) ?>" required> <?= e($nombre) ?></label>
                <?php endforeach; ?>
            </fieldset>
            <label class="bloque-separado">Observación de calidad <small id="ayuda-observacion">Obligatoria si el resultado es no apto.</small>
                <textarea id="observacion_calidad" name="observacion_calidad" maxlength="500" rows="3"></textarea>
            </label>
        </section>
        <div class="form-actions">
            <a class="boton-secundario" href="?vista=calidad">Volver a la bandeja</a>
            <button class="boton-principal" name="accion" value="calificar-encuesta">Publicar resultado</button>
        </div>
    </form>
<?php else: ?>
    <section class="tabla-card bloque-separado nota-encuesta resultado-publicado <?= e($encuesta['estado']) ?>">
        <h2>Resultado publicado: <?= e($etiquetaEstado) ?></h2>
        <p>Por <?= e($encuesta['revisor']) ?> el <?= e(substr($encuesta['revisada_en'], 0, 16)) ?>, <?= e($encuesta['dias']) ?> días después de la radicación.</p>
        <?php if ($encuesta['observacion_calidad']): ?><p><?= nl2br(e($encuesta['observacion_calidad'])) ?></p><?php endif; ?>
    </section>
    <div class="detalle-acciones"><a class="boton-secundario" href="?vista=calidad&amp;estado=<?= e($encuesta['estado']) ?>">Volver a la bandeja</a></div>
<?php endif; ?>
<?php endif; ?>
