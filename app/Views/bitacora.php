<div class="cabecera-pagina">
    <div>
        <p class="miga">Inicio <span>/</span> Bitácora</p>
        <h1>Bitácora diaria</h1>
        <p>Consulta las solicitudes registradas por todos los puntos de atención.</p>
    </div>
</div>

<form method="get" class="filtro-card">
    <input type="hidden" name="vista" value="bitacora">
    <div class="filtro-icono" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg></div>
    <label>Fecha de consulta <input type="date" name="fecha" value="<?= e(is_string($fecha) ? $fecha : '') ?>" required></label>
    <button class="boton-principal">Consultar solicitudes</button>
</form>

<div class="tabla-card">
    <div class="tabla-cabecera">
        <div><h2>Solicitudes registradas</h2><p><?= e(is_string($fecha) && $fecha ? $fecha : 'Selecciona una fecha') ?></p></div>
        <?php if ($solicitudes): ?><span class="contador"><?= count($solicitudes) ?> <?= count($solicitudes) === 1 ? 'registro' : 'registros' ?></span><?php endif; ?>
    </div>
    <?php if (!$solicitudes && !$mensaje): ?>
        <div class="estado-vacio">
            <span aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 5h16M4 12h16M4 19h10"/></svg></span>
            <h3>No hay solicitudes</h3><p>No se encontraron registros para la fecha seleccionada.</p>
        </div>
    <?php endif; ?>
    <?php if ($solicitudes): ?>
        <div class="tabla">
            <table>
                <thead><tr><th>Radicado</th><th>Hora</th><th>Punto</th><th>Persona</th><th>Dirección</th><th>Ubicación</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($solicitudes as $fila): ?>
                    <tr>
                        <td><span class="radicado-numero">#<?= e($fila['id']) ?></span></td>
                        <td><?= e(substr($fila['fecha'], 11, 5)) ?></td>
                        <td><?= e($fila['punto_nombre']) ?></td>
                        <td><strong><?= e($fila['nombres'] . ' ' . $fila['apellidos']) ?></strong></td>
                        <td><?= e($fila['direccion']) ?> <small><?= e($fila['barrio'] ?? $fila['corregimiento']) ?></small></td>
                        <td><span class="coordenada-tabla"><?= e($fila['latitud']) ?><br><?= e($fila['longitud']) ?></span></td>
                        <td><a class="ver-detalle" href="?<?= e(http_build_query(['vista' => 'detalle', 'id' => $fila['id'], 'fecha' => $fecha])) ?>" aria-label="Ver detalle del radicado <?= e($fila['id']) ?>">Ver detalle</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
