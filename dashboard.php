<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

require_once __DIR__ . '/config/conexion.php';

$stmtTotal = $pdo->query('SELECT COUNT(*) AS total FROM eventos');
$total = (int)($stmtTotal->fetch()['total'] ?? 0);

$stmtProx = $pdo->prepare('SELECT * FROM eventos WHERE fecha >= CURDATE() ORDER BY fecha ASC LIMIT 5');
$stmtProx->execute();
$proximos = $stmtProx->fetchAll();

$titulo = 'Dashboard';
$pagina = 'dashboard';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="row g-3 mb-3">
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm card-hover h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-secondary small">Total de eventos</div>
                        <div class="display-6 fw-semibold mb-0"><?= e($total) ?></div>
                    </div>
                    <div class="display-6 text-primary"><i class="bi bi-collection"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm card-hover h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-secondary small">Acción rápida</div>
                        <div class="h5 mb-0">Crear evento</div>
                    </div>
                    <a class="btn btn-primary" href="crear_evento.php">
                        <i class="bi bi-plus-circle"></i> Nuevo
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm card-hover h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-secondary small">Ver listado</div>
                        <div class="h5 mb-0">Administrar eventos</div>
                    </div>
                    <a class="btn btn-outline-primary" href="eventos.php">
                        <i class="bi bi-table"></i> Ver
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <div class="d-flex align-items-center justify-content-between">
            <div class="fw-semibold"><i class="bi bi-clock-history"></i> Próximos eventos</div>
            <a class="btn btn-sm btn-outline-secondary" href="eventos.php">Ver todos</a>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($proximos)): ?>
            <div class="alert alert-light border mb-0">
                No hay eventos próximos. Puedes crear uno desde <a href="crear_evento.php">aquí</a>.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Fecha</th>
                            <th>Lugar</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($proximos as $ev): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($ev['nombre']) ?></td>
                                <td><?= e($ev['fecha']) ?></td>
                                <td><?= e($ev['lugar']) ?></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-primary" href="editar_evento.php?id=<?= e($ev['id']) ?>">
                                        <i class="bi bi-pencil-square"></i> Editar
                                    </a>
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

