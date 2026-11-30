<section class="bienvenida">
    <div>
        <p class="sobrelinea">Área de trabajo</p>
        <h1>Buen día, <?= e($nombreRol) ?></h1>
        <p>Gestiona la operación de encuestas desde tu panel.</p>
    </div>
    <span class="estado-sistema"><i aria-hidden="true"></i> Sistema disponible</span>
</section>

<section class="resumen-grid" aria-label="Resumen de la sesión">
    <article class="resumen-card">
        <span class="resumen-icono azul" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></span>
        <div><small>Perfil activo</small><strong><?= e($nombreRol) ?></strong></div>
    </article>
    <article class="resumen-card">
        <span class="resumen-icono amarillo" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 10-8 10S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
        <div><small>Punto asignado</small><strong><?= $usuario['punto'] ? 'Comuna ' . e($usuario['punto']) : 'Cobertura general' ?></strong></div>
    </article>
    <article class="resumen-card">
        <span class="resumen-icono verde" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m5 12 4 4L19 6"/></svg></span>
        <div><small>Sesión</small><strong>Protegida</strong></div>
    </article>
</section>

<section class="modulo-destacado">
    <div class="modulo-contenido">
        <p class="sobrelinea">Acción principal</p>
        <?php if ($rol === 'ventanilla'): ?>
            <h2>Registra una nueva solicitud</h2>
            <p>Completa la información del ciudadano, selecciona el sector y confirma la ubicación de la visita en el mapa.</p>
            <a class="accion" href="?vista=radicar">Nueva solicitud</a>
        <?php elseif ($rol === 'enrutador'): ?>
            <h2>Consulta la operación del día</h2>
            <p>Revisa las solicitudes de todos los puntos de atención y abre cada radicado para ver su información completa.</p>
            <a class="accion" href="?vista=bitacora">Consultar bitácora</a>
        <?php elseif ($rol === 'administrador'): ?>
            <h2>Analiza la operación</h2>
            <p>Consulta indicadores, puntos de atención y genera el informe administrativo en PDF.</p>
            <a class="accion" href="?vista=dashboard">Abrir dashboard</a>
        <?php elseif ($rol === 'encuestador'): ?>
            <h2>Consulta tus recorridos</h2>
            <p>Abre las hojas de ruta asignadas, revisa el orden de visitas y descarga el PDF.</p>
            <a class="accion" href="?vista=mis-rutas">Ver mis rutas</a>
        <?php elseif ($rol === 'calidad'): ?>
            <h2>Consulta la cobertura</h2>
            <p>Revisa la ubicación de los puntos fijos de atención definidos para la operación.</p>
            <a class="accion" href="?vista=puntos">Ver puntos</a>
        <?php else: ?>
            <h2>Tu sesión está lista</h2>
            <p>Las funciones especializadas de este perfil se incorporarán en la siguiente etapa del proyecto.</p>
        <?php endif; ?>
    </div>
    <div class="modulo-ilustracion" aria-hidden="true">
        <span></span><span></span><span></span>
        <svg viewBox="0 0 120 120" fill="none"><path d="M60 105s35-29 35-60a35 35 0 1 0-70 0c0 31 35 60 35 60Z" fill="currentColor" opacity=".16"/><circle cx="60" cy="45" r="14" fill="currentColor" opacity=".48"/><path d="m44 74 10 10 22-24" stroke="currentColor" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </div>
</section>
