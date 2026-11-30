<?php if ($detalle): ?>
    <div class="cabecera-pagina detalle-cabecera">
        <div>
            <p class="miga">Bitácora <span>/</span> Radicado #<?= e($detalle['id']) ?></p>
            <h1>Detalle de la solicitud</h1>
            <p>Información completa del registro seleccionado.</p>
        </div>
        <?php $estadoEncuesta = $detalle['encuesta_estado'] ?? null; ?>
        <span class="estado-chip <?= e($estadoEncuesta ?? 'generada') ?>"><?= e(
            ['pendiente' => 'Encuesta en revisión', 'apto' => 'Resultado: apto', 'no_apto' => 'Resultado: no apto'][$estadoEncuesta] ?? 'Sin encuesta'
        ) ?></span>
    </div>
    <section class="detalle-card">
        <div class="detalle-identidad">
            <span class="avatar-persona" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($detalle['nombres'], 0, 1) . mb_substr($detalle['apellidos'], 0, 1))) ?></span>
            <div><small>Solicitante</small><h2><?= e($detalle['nombres'] . ' ' . $detalle['apellidos']) ?></h2><p>Radicado #<?= e($detalle['id']) ?></p></div>
        </div>
        <dl class="ficha">
            <div><dt>Celular</dt><dd><?= e($detalle['celular']) ?></dd></div>
            <div><dt>Fecha y hora</dt><dd><?= e($detalle['fecha']) ?></dd></div>
            <div><dt>Punto de atención</dt><dd><?= e($detalle['punto_nombre']) ?></dd></div>
            <div><dt>Dirección</dt><dd><?= e($detalle['direccion']) ?></dd></div>
            <div><dt>Zona de la visita</dt><dd><?= e($detalle['comuna'] ? 'Comuna ' . $detalle['comuna'] . ' · ' . $detalle['barrio'] : $detalle['corregimiento']) ?></dd></div>
            <div><dt>Coordenadas</dt><dd><?= e($detalle['latitud']) ?>, <?= e($detalle['longitud']) ?></dd></div>
        </dl>
    </section>
    <div class="detalle-acciones"><a class="boton-secundario" href="?<?= e(http_build_query(['vista' => 'bitacora', 'fecha' => $fecha])) ?>">Volver a la bitácora</a></div>
<?php endif; ?>
