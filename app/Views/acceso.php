<section class="acceso">
    <div class="acceso-cabecera">
        <span class="acceso-icono" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 11V7a7 7 0 0 1 14 0v4"/><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M12 15v2"/></svg>
        </span>
        <div>
            <p class="sobrelinea">Acceso seguro</p>
            <h1>Bienvenido</h1>
        </div>
    </div>
    <p class="texto-secundario">Ingresa con la cuenta asignada para acceder a tu área de trabajo.</p>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <label>Usuario
            <span class="campo-icono">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                <input name="usuario" autocomplete="username" placeholder="Escribe tu usuario" required autofocus>
            </span>
        </label>
        <label>Contraseña
            <span class="campo-icono">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                <input type="password" name="clave" autocomplete="current-password" placeholder="Escribe tu contraseña" required>
            </span>
        </label>
        <button class="boton-principal" name="accion" value="entrar">Ingresar al sistema</button>
    </form>
    <p class="ayuda-acceso">¿Problemas para ingresar? Comunícate con el administrador del sistema.</p>
</section>
