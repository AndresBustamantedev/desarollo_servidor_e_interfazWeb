<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

require_once __DIR__ . '/config/conexion.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    set_flash('danger', 'ID inválido.');
    header('Location: eventos.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM eventos WHERE id = :id');
$stmt->execute([':id' => $id]);
$evento = $stmt->fetch();

if (!$evento) {
    set_flash('danger', 'Evento no encontrado.');
    header('Location: eventos.php');
    exit;
}

$old = get_old();
if (!empty($old)) {
    $evento = array_merge($evento, $old);
}

$titulo = 'Editar evento';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-9">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h1 class="h4 mb-0">Editar evento #<?= e($id) ?></h1>
            <a class="btn btn-outline-secondary btn-sm" href="eventos.php">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="post" action="actualizar_evento.php" class="needs-validation" novalidate>
                    <input type="hidden" name="id" value="<?= e($id) ?>">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="nombre">Nombre</label>
                            <input class="form-control" type="text" id="nombre" name="nombre" required maxlength="100" value="<?= e($evento['nombre'] ?? '') ?>">
                            <div class="invalid-feedback">El nombre es obligatorio.</div>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="fecha">Fecha</label>
                            <input class="form-control" type="date" id="fecha" name="fecha" required value="<?= e($evento['fecha'] ?? '') ?>">
                            <div class="invalid-feedback">La fecha es obligatoria.</div>
                        </div>
                        <div class="col-12 col-md-8">
                            <label class="form-label" for="lugar">Lugar</label>
                            <input class="form-control" type="text" id="lugar" name="lugar" maxlength="100" value="<?= e($evento['lugar'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="descripcion">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="4"><?= e($evento['descripcion'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label" for="capacidad">Capacidad</label>
                            <input class="form-control" type="number" id="capacidad" name="capacidad" min="0" step="1" value="<?= e($evento['capacidad'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-save"></i> Actualizar
                        </button>
                        <a class="btn btn-outline-secondary" href="eventos.php">Cancelar</a>
                    </div>
                </form>
            </div>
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

