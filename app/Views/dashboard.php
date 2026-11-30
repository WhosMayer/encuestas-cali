<div class="cabecera-pagina">
    <div><p class="miga">Inicio <span>/</span> Dashboard</p><h1>Dashboard administrativo</h1><p>Indicadores de atención, asignación y entrega de rutas.</p></div>
    <a class="boton-principal" href="?vista=informe" target="_blank">Generar informe PDF</a>
</div>

<section class="kpi-grid" aria-label="Indicadores del sistema">
    <?php foreach ([
        ['Solicitudes', $metricas['solicitudes'], 'azul'], ['Pendientes', $metricas['pendientes'], 'amarillo'],
        ['Rutas', $metricas['rutas'], 'verde'], ['Entregadas', $metricas['entregadas'], 'azul'],
        ['Más de 15 días', $metricas['vencidas'], 'rojo'], ['Encuestadores', $metricas['encuestadores'], 'verde'],
    ] as [$etiqueta, $valor, $tono]): ?>
        <article class="kpi-card <?= e($tono) ?>"><small><?= e($etiqueta) ?></small><strong><?= e($valor) ?></strong></article>
    <?php endforeach; ?>
</section>

<section class="dashboard-grid">
    <article class="tabla-card mapa-card">
        <div class="tabla-cabecera"><div><h2>Puntos de atención</h2><p>Ubicación fija y solicitudes registradas.</p></div></div>
        <div id="puntos-mapa" data-puntos='<?= e(json_encode($puntos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>' aria-label="Mapa de puntos de atención"></div>
    </article>
    <article class="tabla-card distribucion-card">
        <div class="tabla-cabecera"><div><h2>Distribución territorial</h2><p>Solicitudes por tipo de zona.</p></div></div>
        <div class="distribucion">
            <div><span>Urbanas</span><strong><?= e($metricas['urbanas']) ?></strong></div>
            <div><span>Rurales</span><strong><?= e($metricas['rurales']) ?></strong></div>
        </div>
    </article>
</section>

<section class="tabla-card bloque-separado">
    <div class="tabla-cabecera"><div><h2>Rutas recientes</h2><p>Últimas cargas generadas.</p></div></div>
    <?php if (!$rutas): ?><div class="estado-vacio"><h3>Sin rutas generadas</h3><p>El historial aparecerá cuando el enrutador cree la primera carga.</p></div><?php endif; ?>
    <?php if ($rutas): ?><div class="tabla"><table><thead><tr><th>Hoja</th><th>Fecha</th><th>Encuestador</th><th>Punto</th><th>Carga</th><th>Estado</th></tr></thead><tbody>
        <?php foreach ($rutas as $fila): ?><tr><td>#<?= e($fila['id']) ?></td><td><?= e($fila['fecha_ruta']) ?></td><td><?= e($fila['encuestador']) ?></td><td><?= e($fila['punto_nombre']) ?></td><td><?= e($fila['total']) ?>/20</td><td><span class="estado-chip <?= e($fila['estado']) ?>"><?= e(ucfirst($fila['estado'])) ?></span></td></tr><?php endforeach; ?>
    </tbody></table></div><?php endif; ?>
</section>
