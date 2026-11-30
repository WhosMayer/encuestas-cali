<div class="cabecera-pagina">
    <div><p class="miga">Inicio <span>/</span> Entregar rutas</p><h1>Entrega de hojas de ruta</h1><p>Hojas programadas para el punto Comuna <?= e($usuario['punto']) ?>.</p></div>
    <span class="punto-badge"><?= count($rutas) ?> hojas</span>
</div>

<section class="rutas-grid">
    <?php if (!$rutas): ?><div class="estado-vacio panel-vacio"><h3>No hay hojas para este punto</h3><p>Cuando el enrutador genere una carga aparecerá aquí.</p></div><?php endif; ?>
    <?php foreach ($rutas as $fila): ?>
        <article class="ruta-card">
            <div class="ruta-card-top"><span class="radicado-numero">Hoja #<?= e($fila['id']) ?></span><span class="estado-chip <?= e($fila['estado']) ?>"><?= e(ucfirst($fila['estado'])) ?></span></div>
            <h2><?= e($fila['encuestador']) ?></h2>
            <dl><div><dt>Fecha</dt><dd><?= e($fila['fecha_ruta']) ?></dd></div><div><dt>Carga</dt><dd><?= e($fila['total']) ?>/20</dd></div></dl>
            <div class="ruta-card-acciones">
                <a class="boton-secundario" href="?vista=ruta&amp;id=<?= e($fila['id']) ?>">Ver hoja</a>
                <?php if ($fila['estado'] === 'generada'): ?>
                    <form method="post"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><input type="hidden" name="ruta_id" value="<?= e($fila['id']) ?>"><button name="accion" value="entregar-ruta">Confirmar entrega</button></form>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</section>
