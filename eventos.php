<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

require_once __DIR__ . '/config/conexion.php';

$stmt = $pdo->query('SELECT * FROM eventos ORDER BY fecha DESC, id DESC');
$eventos = $stmt->fetchAll();

$titulo = 'Eventos';
$pagina = 'eventos';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h4 mb-0">Listado de eventos</h1>
        <div class="text-secondary small">CRUD básico con PDO y Bootstrap 5</div>
    </div>
    <a class="btn btn-primary" href="crear_evento.php">
        <i class="bi bi-plus-circle"></i> Crear evento
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <?php if (empty($eventos)): ?>
            <div class="alert alert-light border mb-0">
                Aún no hay eventos. Crea el primero desde <a href="crear_evento.php">aquí</a>.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Fecha</th>
                            <th>Lugar</th>
                            <th>Capacidad</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($eventos as $ev): ?>
                            <tr>
                                <td><?= e($ev['id']) ?></td>
                                <td class="fw-semibold"><?= e($ev['nombre']) ?></td>
                                <td><?= e($ev['fecha']) ?></td>
                                <td><?= e($ev['lugar']) ?></td>
                                <td><?= e($ev['capacidad']) ?></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-primary" href="editar_evento.php?id=<?= e($ev['id']) ?>">
                                        <i class="bi bi-pencil-square"></i> Editar
                                    </a>

                                    <form class="d-inline" method="post" action="eliminar_evento.php" onsubmit="return confirm('¿Eliminar este evento?');">
                                        <input type="hidden" name="id" value="<?= e($ev['id']) ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

