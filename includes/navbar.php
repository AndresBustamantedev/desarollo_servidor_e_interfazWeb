<?php
$pagina = $pagina ?? '';
?>
<nav class="navbar navbar-expand-lg bg-white rounded-3 shadow-sm mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-semibold" href="dashboard.php">
            <i class="bi bi-calendar2-event"></i> Eventos Tech
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $pagina === 'dashboard' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $pagina === 'eventos' ? 'active' : '' ?>" href="eventos.php">Eventos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $pagina === 'crear' ? 'active' : '' ?>" href="crear_evento.php">Crear</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <span class="text-secondary small d-none d-lg-inline">
                    <i class="bi bi-person-circle"></i> <?= e($_SESSION['usuario'] ?? '') ?>
                </span>
                <a class="btn btn-outline-danger btn-sm" href="logout.php">
                    <i class="bi bi-box-arrow-right"></i> Salir
                </a>
            </div>
        </div>
    </div>
</nav>

