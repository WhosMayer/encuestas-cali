<div class="cabecera-pagina">
    <div>
        <p class="miga">Panel <span>/</span> Nueva solicitud</p>
        <h1>Radicar solicitud</h1>
        <p>Completa la información para programar la visita domiciliaria.</p>
    </div>
    <span class="punto-badge">
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 10-8 10S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
        Punto · Comuna <?= e($usuario['punto']) ?>
    </span>
</div>
<?php if ($radicada): ?><p class="alerta exito" role="status">Solicitud #<?= e($radicada) ?> registrada correctamente.</p><?php endif; ?>
<?php if ($errores): ?>
    <div class="alerta error resumen-errores" role="alert">
        <strong>Revisa los campos señalados</strong>
        <ul>
        <?php foreach ($errores as $campo => $error): ?>
            <li><a href="#<?= e($campo) ?>"><?= e($error) ?></a></li>
        <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
<form method="post" class="formulario-solicitud" autocomplete="off" data-form-type="other">
    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
    <div class="autocompletado-trampa" aria-hidden="true">
        <label>Correo
            <input type="email" name="correo_autocompletado" autocomplete="email" tabindex="-1">
        </label>
    </div>
    <section class="form-section">
        <div class="section-heading">
            <span>1</span>
            <div><h2>Datos del solicitante</h2><p>Información básica de la persona que recibirá la visita.</p></div>
        </div>
        <div class="campos">
            <?php foreach (['nombres' => 'Nombres', 'apellidos' => 'Apellidos', 'celular' => 'Celular', 'direccion' => 'Dirección'] as $campo => $etiqueta): ?>
                <label><?= e($etiqueta) ?>
                    <input id="<?= e($campo) ?>" name="<?= e($campo) ?>" value="<?= e($datos[$campo] ?? '') ?>"
                           <?= $campo === 'celular' ? 'type="tel" inputmode="numeric"' : 'type="text"' ?>
                           autocomplete="off" data-form-type="other" required
                           <?= isset($errores[$campo]) ? 'aria-invalid="true" aria-describedby="' . e($campo) . '-error"' : '' ?>
                           placeholder="<?= $campo === 'celular' ? 'Ej. 3001234567' : ($campo === 'direccion' ? 'Ej. Calle 10 # 20-30' : 'Escribe ' . strtolower($etiqueta)) ?>">
                    <?php if (isset($errores[$campo])): ?>
                        <small class="mensaje-campo" id="<?= e($campo) ?>-error"><?= e($errores[$campo]) ?></small>
                    <?php endif; ?>
                </label>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="form-section">
        <div class="section-heading">
            <span>2</span>
            <div><h2>Sector de la visita</h2><p>Selecciona la zona y el sector correspondiente.</p></div>
        </div>
        <div class="campos">
            <label>Zona
                <select name="zona" id="zona">
                    <option value="urbana">Urbana</option>
                    <option value="rural" <?= ($datos['zona'] ?? '') === 'rural' ? 'selected' : '' ?>>Rural</option>
                </select>
            </label>
            <label>Comuna
                <select name="comuna" id="comuna">
                    <option value="">Selecciona una comuna</option>
                    <?php for ($n = 1; $n <= 22; $n++): ?>
                        <option value="<?= $n ?>" <?= (string) ($datos['comuna'] ?? '') === (string) $n ? 'selected' : '' ?>>Comuna <?= $n ?></option>
                    <?php endfor; ?>
                </select>
            </label>
            <label>Barrio
                <select id="barrio" name="barrio">
                    <option value="">Selecciona un barrio</option>
                    <?php foreach (territorio()['barrios'] as $comuna => $barrios): ?>
                        <optgroup label="Comuna <?= e($comuna) ?>" data-comuna="<?= e($comuna) ?>">
                            <?php foreach ($barrios as $barrio): ?>
                                <option value="<?= e($barrio) ?>" <?= ($datos['comuna'] ?? '') === (string) $comuna && ($datos['barrio'] ?? '') === $barrio ? 'selected' : '' ?>><?= e($barrio) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Corregimiento
                <select name="corregimiento" id="corregimiento">
                    <option value="">Selecciona un corregimiento</option>
                    <?php foreach (territorio()['corregimientos'] as $corregimiento): ?>
                        <option <?= ($datos['corregimiento'] ?? '') === $corregimiento ? 'selected' : '' ?>><?= e($corregimiento) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
    </section>

    <section class="form-section mapa-section">
        <div class="section-heading">
            <span>3</span>
            <div><h2>Ubicación en el mapa</h2><p>El sector se ubica automáticamente; mueve el marcador para ajustar el punto exacto.</p></div>
        </div>
        <p id="estado-mapa" class="estado-mapa" role="status" aria-live="polite">Selecciona la zona y el sector de la visita.</p>
        <div class="mapa-layout">
            <div id="mapa" aria-label="Mapa de Cali"></div>
            <div class="coordenadas-card">
                <span class="coordenadas-icono" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 10-8 10S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
                <h3>Coordenadas</h3>
                <p>Se completan al ubicar o mover el marcador.</p>
                <label>Latitud <input id="latitud" name="latitud" inputmode="decimal" value="<?= e($datos['latitud'] ?? '') ?>" required></label>
                <label>Longitud <input id="longitud" name="longitud" inputmode="decimal" value="<?= e($datos['longitud'] ?? '') ?>" required></label>
            </div>
        </div>
    </section>

    <div class="form-actions">
        <a class="boton-secundario" href="?vista=radicar">Limpiar formulario</a>
        <button class="boton-principal" name="accion" value="radicar">Guardar solicitud</button>
    </div>
</form>
