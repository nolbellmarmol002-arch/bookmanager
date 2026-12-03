<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$db = (new Database())->getConnection();
$totalTiendas = count((new Tienda($db))->getAll());
$totalTitulos = count((new Titulo($db))->getAll());

include __DIR__ . '/includes/header.php';
?>
<h2 class="mb-4">Panel de inicio</h2>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-start border-primary border-4 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-primary fw-bold text-uppercase small">Tiendas</div>
                    <div class="fs-2 fw-bold"><?= $totalTiendas ?></div>
                    <a href="views/tiendas/index.php">Administrar tiendas</a>
                </div>
                <i class="bi bi-shop fs-1 text-secondary"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-start border-success border-4 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-success fw-bold text-uppercase small">Títulos</div>
                    <div class="fs-2 fw-bold"><?= $totalTitulos ?></div>
                    <a href="views/titulos/index.php">Administrar títulos</a>
                </div>
                <i class="bi bi-journal-bookmark fs-1 text-secondary"></i>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>