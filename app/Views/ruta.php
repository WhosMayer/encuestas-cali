<?php if ($ruta): ?>
    <div class="cabecera-pagina">
        <div>
            <p class="miga">Hojas de ruta <span>/</span> Hoja #<?= e($ruta['id']) ?></p>
            <h1>Hoja de ruta #<?= e($ruta['id']) ?></h1>
            <p>Carga programada para <?= e($ruta['fecha_ruta']) ?>.</p>
        </div>
        <a class="boton-principal" href="?vista=ruta-pdf&amp;id=<?= e($ruta['id']) ?>" target="_blank">Abrir PDF</a>
    </div>

    <section class="resumen-grid ruta-resumen">
        <article class="resumen-card"><div><small>Encuestador</small><strong><?= e($ruta['encuestador']) ?></strong></div></article>
        <article class="resumen-card"><div><small>Punto de entrega</small><strong><?= e($ruta['punto_nombre']) ?></strong></div></article>
        <article class="resumen-card"><div><small>Carga</small><strong><?= count($ruta['solicitudes']) ?>/20 encuestas</strong></div></article>
        <article class="resumen-card"><div><small>Estado</small><strong><?= e(ucfirst($ruta['estado'])) ?></strong></div></article>
    </section>

    <section class="tabla-card">
        <div class="tabla-cabecera"><div><h2>Orden de visitas</h2><p>Datos de control y contacto para el recorrido.</p></div></div>
        <div class="tabla"><table>
            <thead><tr><th>Orden</th><th>Radicado</th><th>Persona</th><th>Celular</th><th>Dirección</th><th>Sector</th><th>Coordenadas</th><th>Encuesta</th></tr></thead>
            <tbody><?php foreach ($ruta['solicitudes'] as $fila): ?><tr>
                <td><strong><?= e($fila['orden']) ?></strong></td><td>#<?= e($fila['id']) ?></td>
                <td><?= e($fila['nombres'] . ' ' . $fila['apellidos']) ?></td><td><?= e($fila['celular']) ?></td>
                <td><?= e($fila['direccion']) ?></td><td><?= e($fila['barrio'] ?: $fila['corregimiento']) ?></td>
                <td><span class="coordenada-tabla"><?= e($fila['latitud']) ?><br><?= e($fila['longitud']) ?></span></td>
                <td>
                    <?php if ($fila['encuesta_estado']): ?>
                        <span class="estado-chip <?= e($fila['encuesta_estado']) ?>"><?= e(['pendiente' => 'En revisión', 'apto' => 'Apto', 'no_apto' => 'No apto'][$fila['encuesta_estado']]) ?></span>
                    <?php elseif ($rol === 'encuestador' && $ruta['estado'] === 'entregada'): ?>
                        <a class="ver-detalle" href="?vista=encuesta&amp;solicitud=<?= e($fila['id']) ?>">Diligenciar</a>
                    <?php else: ?>
                        <small><?= $ruta['estado'] === 'entregada' ? 'Sin diligenciar' : 'Hoja sin entregar' ?></small>
                    <?php endif; ?>
                </td>
            </tr><?php endforeach; ?></tbody>
        </table></div>
    </section>

    <div class="detalle-acciones">
        <?php if ($rol === 'enrutador'): ?><a class="boton-secundario" href="?vista=rutas">Volver a rutas</a><?php endif; ?>
        <?php if ($rol === 'ventanilla'): ?><a class="boton-secundario" href="?vista=entregas">Volver a entregas</a><?php endif; ?>
        <?php if ($rol === 'encuestador'): ?><a class="boton-secundario" href="?vista=mis-rutas">Volver a mis rutas</a><?php endif; ?>
    </div>
<?php endif; ?>
