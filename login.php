<?php
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$titulo = 'Iniciar sesión';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-5">
        <div class="card shadow-sm border-0 card-hover">
            <div class="card-body p-4">
                <div class="text-center mb-3">
                    <div class="display-6 mb-1"><i class="bi bi-shield-lock"></i></div>
                    <h1 class="h4 mb-1">Acceso al sistema</h1>
                    <div class="text-secondary small">Sistema de Gestión de Eventos Tecnológicos</div>
                </div>

                <form method="post" action="validar_login.php" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label class="form-label" for="usuario">Usuario</label>
                        <input class="form-control" type="text" id="usuario" name="usuario" required maxlength="50" autocomplete="username">
                        <div class="invalid-feedback">Ingresa tu usuario.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Contraseña</label>
                        <input class="form-control" type="password" id="password" name="password" required maxlength="50" autocomplete="current-password">
                        <div class="invalid-feedback">Ingresa tu contraseña.</div>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">
                        <i class="bi bi-box-arrow-in-right"></i> Entrar
                    </button>
                </form>

                <div class="text-secondary small mt-3">
                    Usuarios de prueba en <span class="badge text-bg-light border">data/usuarios.txt</span>
                </div>
            </div>
        </div>
        <div class="text-center text-secondary small mt-3">
            Tip: si cambias usuarios.txt, no necesitas tocar la base de datos.
        </div>
    </div>
</div>

<script>
(() => {
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})()
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

