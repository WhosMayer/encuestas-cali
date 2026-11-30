<?php
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$avisoVentana = '';
if ($mensaje) {
    $avisoVentana = $mensaje;
} elseif ($errores) {
    $avisoVentana = "Corrige los siguientes datos:\n- " . implode("\n- ", array_values($errores));
} elseif ($radicada) {
    $avisoVentana = "Solicitud #$radicada registrada correctamente.";
}

$nombreRol = $rol ? ucfirst((string) $rol) : '';
$inicialRol = $nombreRol !== '' ? mb_strtoupper(mb_substr($nombreRol, 0, 1)) : 'E';
$fechaActual = new DateTimeImmutable('now', new DateTimeZone('America/Bogota'));
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Encuestas Cali</title>
    <link rel="stylesheet" href="estilos.css?v=4">
    <?php if ($pantalla === 'radicar'): ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>
        <script src="mapa.js" defer></script>
    <?php endif; ?>
</head>
<body>
<?php if ($usuario): ?>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="marca" href="?vista=inicio">
                <span class="marca-icono" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 10-8 10S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                </span>
                <span>Encuestas Cali<small>Gestión territorial</small></span>
            </a>

            <p class="menu-etiqueta">Menú principal</p>
            <nav class="sidebar-nav" aria-label="Navegación principal">
                <a href="?vista=inicio" <?= $pantalla === 'inicio' ? 'aria-current="page"' : '' ?>>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 11 12 3l9 8"/><path d="M5 10v11h14V10M9 21v-6h6v6"/></svg>
                    <span>Inicio</span>
                </a>
                <?php if ($rol === 'ventanilla'): ?>
                    <a href="?vista=radicar" <?= $pantalla === 'radicar' ? 'aria-current="page"' : '' ?>>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg>
                        <span>Radicar solicitud</span>
                    </a>
                <?php elseif ($rol === 'enrutador'): ?>
                    <a href="?vista=bitacora" <?= in_array($pantalla, ['bitacora', 'detalle'], true) ? 'aria-current="page"' : '' ?>>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5h16M4 12h16M4 19h16"/><circle cx="7" cy="5" r="1" fill="currentColor"/></svg>
                        <span>Bitácora diaria</span>
                    </a>
                <?php endif; ?>
            </nav>

            <div class="sesion-card">
                <div class="avatar" aria-hidden="true"><?= e($inicialRol) ?></div>
                <div class="sesion-datos">
                    <strong><?= e($nombreRol) ?></strong>
                    <small><?= $usuario['punto'] ? 'Punto · Comuna ' . e($usuario['punto']) : 'Usuario del sistema' ?></small>
                </div>
                <form method="post" class="cerrar-form">
                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                    <button class="boton-icono" name="accion" value="salir" title="Cerrar sesión" aria-label="Cerrar sesión">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M14 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/></svg>
                    </button>
                </form>
            </div>
        </aside>

        <div class="app-content">
            <header class="topbar">
                <div>
                    <small>Panel operativo</small>
                    <strong><?= e($nombreRol) ?></strong>
                </div>
                <div class="fecha-hoy">
                    <span aria-hidden="true"><?= e($fechaActual->format('d')) ?></span>
                    <div><small><?= e($fechaActual->format('m/Y')) ?></small><strong>Cali</strong></div>
                </div>
            </header>
            <main id="contenido">
                <?php if ($mensaje): ?><p class="alerta error" role="alert"><?= e($mensaje) ?></p><?php endif; ?>
                <?php require __DIR__ . '/' . $pantalla . '.php'; ?>
            </main>
        </div>
    </div>
<?php else: ?>
    <div class="login-shell">
        <section class="login-showcase" aria-label="Presentación de Encuestas Cali">
            <a class="marca marca-login" href="./">
                <span class="marca-icono" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 10-8 10S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
                <span>Encuestas Cali<small>Gestión territorial</small></span>
            </a>
            <div class="showcase-contenido">
                <p class="sobrelinea">Atención ciudadana</p>
                <h1>Información clara para llegar a cada hogar.</h1>
                <p>Registra solicitudes, ubica visitas y consulta la operación diaria desde un mismo lugar.</p>
                <ul class="beneficios">
                    <li><span>01</span> Registro organizado</li>
                    <li><span>02</span> Ubicación precisa</li>
                    <li><span>03</span> Seguimiento diario</li>
                </ul>
            </div>
            <p class="showcase-pie">Sistema interno · Santiago de Cali</p>
        </section>
        <main class="login-main" id="contenido">
            <?php if ($mensaje): ?><p class="alerta error" role="alert"><?= e($mensaje) ?></p><?php endif; ?>
            <?php require __DIR__ . '/' . $pantalla . '.php'; ?>
        </main>
    </div>
<?php endif; ?>
<?php if ($avisoVentana): ?>
<script>
    window.addEventListener('DOMContentLoaded', () => {
        window.alert(<?= json_encode($avisoVentana, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>);
    });
</script>
<?php endif; ?>
</body>
</html>
