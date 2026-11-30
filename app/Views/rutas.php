<div class="cabecera-pagina">
    <div>
        <p class="miga">Panel <span>/</span> Hojas de ruta</p>
        <h1>Generar hoja de ruta</h1>
        <p>Asigna hasta 20 solicitudes pendientes a un encuestador y define el punto de entrega.</p>
    </div>
    <span class="punto-badge"><?= count($pendientes) ?> solicitudes pendientes</span>
</div>

<form method="post" class="formulario-solicitud ruta-form">
    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
    <section class="form-section">
        <div class="section-heading">
            <span>1</span>
            <div><h2>Programación</h2><p>La ventanilla entregará la hoja en el punto seleccionado.</p></div>
        </div>
        <div class="campos ruta-config">
            <label>Encuestador
                <select name="encuestador" required>
                    <option value="">Selecciona un encuestador</option>
                    <?php foreach ($encuestadores as $encuestador): ?>
                        <option value="<?= e($encuestador['id']) ?>"><?= e($encuestador['usuario']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Punto de entrega
                <select name="punto" required>
                    <option value="">Selecciona un punto</option>
                    <?php foreach ($puntos as $punto): ?>
                        <option value="<?= e($punto['comuna']) ?>"><?= e($punto['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Fecha de trabajo
                <input type="date" name="fecha_ruta" min="<?= e(date('Y-m-d')) ?>" value="<?= e(date('Y-m-d', strtotime('+1 day'))) ?>" required>
            </label>
        </div>
    </section>

    <section class="form-section">
        <div class="section-heading">
            <span>2</span>
            <div><h2>Solicitudes para la carga</h2><p>Selecciona entre 1 y 20 registros. Las solicitudes más antiguas aparecen primero.</p></div>
        </div>
        <?php if ($pendientes): ?>
            <div class="tabla tabla-seleccion">
                <table>
                    <thead><tr><th>Elegir</th><th>Radicado</th><th>Espera</th><th>Persona</th><th>Dirección</th><th>Zona</th><th>Punto</th></tr></thead>
                    <tbody>
                    <?php foreach ($pendientes as $fila): ?>
                        <tr>
                            <td><input class="check-ruta" type="checkbox" name="solicitudes[]" value="<?= e($fila['id']) ?>" aria-label="Agregar solicitud <?= e($fila['id']) ?>"></td>
                            <td><span class="radicado-numero">#<?= e($fila['id']) ?></span></td>
                            <td><span class="dias-espera <?= (int) $fila['dias_espera'] > 15 ? 'vencida' : '' ?>"><?= e($fila['dias_espera']) ?> días</span></td>
                            <td><strong><?= e($fila['nombres'] . ' ' . $fila['apellidos']) ?></strong></td>
                            <td><?= e($fila['direccion']) ?><small><?= e($fila['barrio'] ?? $fila['corregimiento']) ?></small></td>
                            <td><?= e(ucfirst($fila['zona'])) ?></td>
                            <td><?= e($fila['punto_nombre']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="estado-vacio"><h3>No hay solicitudes pendientes</h3><p>Todas las solicitudes ya pertenecen a una hoja de ruta.</p></div>
        <?php endif; ?>
    </section>
    <?php if ($pendientes): ?>
        <div class="form-actions">
            <p class="contador-seleccion" id="contador-seleccion" aria-live="polite">Selecciona entre 1 y 20 solicitudes.</p>
            <button class="boton-principal" id="generar-ruta" name="accion" value="generar-ruta">Generar hoja de ruta</button>
        </div>
    <?php endif; ?>
</form>

<section class="tabla-card bloque-separado">
    <div class="tabla-cabecera"><div><h2>Historial de rutas</h2><p>Control de generación y entrega.</p></div></div>
    <?php if (!$rutas): ?><div class="estado-vacio"><h3>Aún no hay rutas</h3><p>La primera aparecerá después de generar una carga.</p></div><?php endif; ?>
    <?php if ($rutas): ?>
        <div class="tabla"><table>
            <thead><tr><th>Hoja</th><th>Fecha</th><th>Encuestador</th><th>Punto</th><th>Carga</th><th>Estado</th><th></th></tr></thead>
            <tbody><?php foreach ($rutas as $fila): ?><tr>
                <td><span class="radicado-numero">#<?= e($fila['id']) ?></span></td>
                <td><?= e($fila['fecha_ruta']) ?></td><td><?= e($fila['encuestador']) ?></td><td><?= e($fila['punto_nombre']) ?></td>
                <td><?= e($fila['total']) ?>/20</td><td><span class="estado-chip <?= e($fila['estado']) ?>"><?= e(ucfirst($fila['estado'])) ?></span></td>
                <td><a class="ver-detalle" href="?vista=ruta&amp;id=<?= e($fila['id']) ?>">Ver hoja</a></td>
            </tr><?php endforeach; ?></tbody>
        </table></div>
    <?php endif; ?>
</section>
