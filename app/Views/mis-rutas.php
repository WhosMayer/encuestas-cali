<div class="cabecera-pagina">
    <div><p class="miga">Panel <span>/</span> Mis rutas</p><h1>Mis hojas de ruta</h1><p>Consulta las cargas asignadas y abre el PDF para el recorrido.</p></div>
    <span class="punto-badge"><?= count($rutas) ?> hojas asignadas</span>
</div>

<section class="rutas-grid">
    <?php if (!$rutas): ?><div class="estado-vacio panel-vacio"><h3>Aún no tienes rutas</h3><p>Las cargas creadas por el enrutador aparecerán aquí.</p></div><?php endif; ?>
    <?php foreach ($rutas as $fila): ?>
        <article class="ruta-card">
            <div class="ruta-card-top"><span class="radicado-numero">Hoja #<?= e($fila['id']) ?></span><span class="estado-chip <?= e($fila['estado']) ?>"><?= e(ucfirst($fila['estado'])) ?></span></div>
            <h2><?= e($fila['fecha_ruta']) ?></h2><p><?= e($fila['punto_nombre']) ?></p>
            <dl><div><dt>Diligenciadas</dt><dd><?= e($fila['diligenciadas']) ?> de <?= e($fila['total']) ?></dd></div><div><dt>Entrega</dt><dd><?= e($fila['entregada_en'] ?: 'Pendiente') ?></dd></div></dl>
            <div class="ruta-card-acciones"><a class="boton-principal" href="?vista=ruta&amp;id=<?= e($fila['id']) ?>">Abrir hoja</a></div>
        </article>
    <?php endforeach; ?>
</section>
