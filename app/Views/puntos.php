<div class="cabecera-pagina">
    <div><p class="miga">Inicio <span>/</span> Puntos</p><h1>Puntos de atención</h1><p>Los ocho puntos fijos requeridos para la operación en Santiago de Cali.</p></div>
    <span class="punto-badge">8 ubicaciones</span>
</div>

<section class="tabla-card mapa-puntos-card">
    <div id="puntos-mapa" data-puntos='<?= e(json_encode($puntos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>' aria-label="Mapa de los puntos de atención"></div>
</section>
<section class="puntos-grid bloque-separado">
    <?php foreach ($puntos as $punto): ?>
        <article class="punto-card"><span>Comuna <?= e($punto['comuna']) ?></span><h2><?= e($punto['nombre']) ?></h2><p><?= e($punto['latitud']) ?>, <?= e($punto['longitud']) ?></p><strong><?= e($punto['solicitudes']) ?> solicitudes</strong></article>
    <?php endforeach; ?>
</section>
