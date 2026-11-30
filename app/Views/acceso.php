<section class="acceso">
    <h1>Iniciar sesión</h1>
    <p class="texto-secundario">Ingresa con la cuenta asignada a tu perfil.</p>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <label>Usuario
            <input name="usuario" autocomplete="username" required autofocus>
        </label>
        <label>Contraseña
            <input type="password" name="clave" autocomplete="current-password" required>
        </label>
        <button class="boton-principal" name="accion" value="entrar">Ingresar</button>
    </form>
    <p class="ayuda-acceso">¿Problemas para ingresar? Comunícate con el administrador del sistema.</p>
</section>
