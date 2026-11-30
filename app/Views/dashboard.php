<?php
$vencidas = (int) $metricas['vencidas'];
$urbanas = (int) $metricas['urbanas'];
$rurales = (int) $metricas['rurales'];
$totalZona = $urbanas + $rurales;
$pctUrbana = $totalZona ? (int) round($urbanas * 100 / $totalZona) : 0;
$pctRural = $totalZona ? 100 - $pctUrbana : 0;
$porPunto = $puntos;
usort($porPunto, static fn (array $a, array $b): int => (int) $b['solicitudes'] <=> (int) $a['solicitudes']);
$maximo = max([1, ...array_map('intval', array_column($puntos, 'solicitudes'))]);
?>
<div class="cabecera-pagina">
    <div><p class="miga">Panel <span>/</span> Dashboard</p><h1>Dashboard administrativo</h1><p>Indicadores de atención, asignación y entrega de rutas.</p></div>
    <a class="boton-principal" href="?vista=informe" target="_blank">Generar informe PDF</a>
</div>

<section class="plazo-card <?= $vencidas ? 'fuera-plazo' : 'en-plazo' ?>" aria-label="Cumplimiento del plazo de 15 días">
    <strong class="plazo-numero"><?= e($vencidas) ?></strong>
    <div class="plazo-texto">
        <h2>Solicitudes con más de 15 días sin asignar</h2>
        <p><?= $vencidas
            ? 'Superaron el plazo institucional de 15 días calendario. Deben priorizarse en la próxima hoja de ruta.'
            : 'Todas las solicitudes pendientes están dentro del plazo institucional de 15 días calendario.' ?></p>
    </div>
    <span class="estado-plazo">
        <?php if ($vencidas): ?>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9 2.4 18a2 2 0 0 0 1.7 3h15.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
            Requiere atención
        <?php else: ?>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 12 5 5L20 7"/></svg>
            Al día
        <?php endif; ?>
    </span>
</section>

<section class="kpi-grid" aria-label="Indicadores del sistema">
    <article class="kpi-card"><small>Solicitudes radicadas</small><strong><?= e($metricas['solicitudes']) ?></strong></article>
    <article class="kpi-card"><small>Pendientes de asignar</small><strong><?= e($metricas['pendientes']) ?></strong></article>
    <article class="kpi-card"><small>Hojas de ruta generadas</small><strong><?= e($metricas['rutas']) ?></strong></article>
    <article class="kpi-card"><small>Hojas entregadas</small><strong><?= e($metricas['entregadas']) ?></strong><span>de <?= e($metricas['rutas']) ?> generadas</span></article>
    <article class="kpi-card"><small>Encuestadores</small><strong><?= e($metricas['encuestadores']) ?></strong></article>
</section>

<?php
$publicadas = $metricas['aptas'] + $metricas['no_aptas'];
$pctATiempo = $publicadas ? (int) round($metricas['a_tiempo'] * 100 / $publicadas) : null;
?>
<h2 class="titulo-seccion">Encuestas y calidad</h2>
<section class="kpi-grid" aria-label="Indicadores de encuestas y calidad">
    <article class="kpi-card"><small>Encuestas diligenciadas</small><strong><?= e($metricas['encuestas']) ?></strong></article>
    <article class="kpi-card"><small>En revisión de calidad</small><strong><?= e($metricas['en_revision']) ?></strong></article>
    <article class="kpi-card"><small>Resultado apto</small><strong><?= e($metricas['aptas']) ?></strong></article>
    <article class="kpi-card"><small>Resultado no apto</small><strong><?= e($metricas['no_aptas']) ?></strong></article>
    <article class="kpi-card"><small>Publicados en 15 días o menos</small><strong><?= $pctATiempo === null ? '—' : e($pctATiempo) . '%' ?></strong><span><?= e($metricas['a_tiempo']) ?> de <?= e($publicadas) ?> resultados</span></article>
</section>

<section class="dashboard-grid">
    <article class="tabla-card">
        <div class="tabla-cabecera"><div><h2>Solicitudes por punto de atención</h2><p>Total radicado en cada punto, de mayor a menor.</p></div></div>
        <ul class="barras">
            <?php foreach ($porPunto as $punto): $valor = (int) $punto['solicitudes']; ?>
                <li title="<?= e($punto['nombre'] . ': ' . $valor . ' solicitudes') ?>">
                    <span class="barra-etiqueta"><?= e($punto['nombre']) ?></span>
                    <span class="barra-pista"><span class="barra" style="width: <?= e(round($valor * 100 / $maximo, 1)) ?>%"></span></span>
                    <span class="barra-valor"><?= e($valor) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </article>
    <article class="tabla-card">
        <div class="tabla-cabecera"><div><h2>Zona de las solicitudes</h2><p><?= e($totalZona) ?> solicitudes en total.</p></div></div>
        <div class="zonas">
            <?php if ($totalZona): ?>
                <div class="zona-barra" role="img" aria-label="<?= e("Urbana $pctUrbana %, rural $pctRural %") ?>">
                    <?php if ($urbanas): ?><span class="zona-urbana" style="width: <?= e($pctUrbana) ?>%" title="Urbana: <?= e($urbanas) ?>"></span><?php endif; ?>
                    <?php if ($rurales): ?><span class="zona-rural" style="width: <?= e($pctRural) ?>%" title="Rural: <?= e($rurales) ?>"></span><?php endif; ?>
                </div>
            <?php endif; ?>
            <dl class="zona-leyenda">
                <div><dt><i class="zona-urbana" aria-hidden="true"></i>Urbana</dt><dd><strong><?= e($urbanas) ?></strong> <?= e($pctUrbana) ?>%</dd></div>
                <div><dt><i class="zona-rural" aria-hidden="true"></i>Rural</dt><dd><strong><?= e($rurales) ?></strong> <?= e($pctRural) ?>%</dd></div>
            </dl>
        </div>
    </article>
</section>

<section class="tabla-card bloque-separado mapa-card">
    <div class="tabla-cabecera"><div><h2>Puntos de atención</h2><p>Ubicación fija de los ocho puntos y solicitudes registradas.</p></div></div>
    <div id="puntos-mapa" data-puntos='<?= e(json_encode($puntos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>' aria-label="Mapa de puntos de atención"></div>
</section>

<section class="tabla-card bloque-separado">
    <div class="tabla-cabecera"><div><h2>Rutas recientes</h2><p>Últimas cargas generadas.</p></div></div>
    <?php if (!$rutas): ?><div class="estado-vacio"><h3>Sin rutas generadas</h3><p>El historial aparecerá cuando el enrutador cree la primera carga.</p></div><?php endif; ?>
    <?php if ($rutas): ?><div class="tabla"><table><thead><tr><th>Hoja</th><th>Fecha</th><th>Encuestador</th><th>Punto</th><th>Carga</th><th>Estado</th></tr></thead><tbody>
        <?php foreach ($rutas as $fila): ?><tr><td>#<?= e($fila['id']) ?></td><td><?= e($fila['fecha_ruta']) ?></td><td><?= e($fila['encuestador']) ?></td><td><?= e($fila['punto_nombre']) ?></td><td><?= e($fila['total']) ?>/20</td><td><span class="estado-chip <?= e($fila['estado']) ?>"><?= e(ucfirst($fila['estado'])) ?></span></td></tr><?php endforeach; ?>
    </tbody></table></div><?php endif; ?>
</section>
