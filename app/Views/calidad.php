<?php
$pestanas = ['pendiente' => 'Por revisar', 'apto' => 'Aptas', 'no_apto' => 'No aptas'];
$revisadas = $estadoFiltro !== 'pendiente';
?>
<div class="cabecera-pagina">
    <div>
        <p class="miga">Panel <span>/</span> Revisión de encuestas</p>
        <h1>Revisión de calidad</h1>
        <p>Verifica las encuestas diligenciadas y publica el resultado oficial: apto o no apto.</p>
    </div>
    <span class="punto-badge"><?= e($conteos['pendiente'] ?? 0) ?> por revisar</span>
</div>

<nav class="filtro-estados" aria-label="Estado de las encuestas">
    <?php foreach ($pestanas as $clave => $nombre): ?>
        <a href="?vista=calidad&amp;estado=<?= e($clave) ?>" <?= $estadoFiltro === $clave ? 'aria-current="page"' : '' ?>>
            <?= e($nombre) ?> <span><?= e($conteos[$clave] ?? 0) ?></span>
        </a>
    <?php endforeach; ?>
</nav>

<section class="tabla-card">
    <div class="tabla-cabecera">
        <div>
            <h2><?= e($pestanas[$estadoFiltro]) ?></h2>
            <p><?= $revisadas
                ? 'Resultados publicados. Los días cuentan desde la radicación hasta la publicación.'
                : 'Las más antiguas primero. Los días cuentan desde la radicación; el plazo institucional es de 15.' ?></p>
        </div>
    </div>
    <?php if (!$encuestas): ?>
        <div class="estado-vacio">
            <h3><?= $revisadas ? 'Sin resultados en esta categoría' : 'No hay encuestas por revisar' ?></h3>
            <p><?= $revisadas ? 'Aparecerán cuando calidad publique resultados.' : 'Las encuestas aparecen aquí cuando el encuestador las envía.' ?></p>
        </div>
    <?php else: ?>
        <div class="tabla"><table>
            <thead><tr><th>Radicado</th><th>Jefe de hogar</th><th>Sector</th><th>Encuestador</th><th>Diligenciada</th><th>Días</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($encuestas as $fila): ?>
                <tr>
                    <td><span class="radicado-numero">#<?= e($fila['solicitud_id']) ?></span></td>
                    <td><strong><?= e($fila['nombre_jefe']) ?></strong></td>
                    <td><?= e($fila['barrio'] ?? $fila['corregimiento']) ?></td>
                    <td><?= e($fila['encuestador']) ?></td>
                    <td><?= e(substr($fila['realizada_en'], 0, 16)) ?></td>
                    <td><span class="dias-espera <?= (int) $fila['dias'] > 15 ? 'vencida' : '' ?>"><?= e($fila['dias']) ?> días</span></td>
                    <td><a class="ver-detalle" href="?vista=revisar&amp;id=<?= e($fila['id']) ?>"><?= $revisadas ? 'Ver' : 'Revisar' ?></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>
</section>
