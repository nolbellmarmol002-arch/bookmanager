<?php


require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

$mensajes = [
    'creada'      => 'Tienda creada correctamente.',
    'actualizada' => 'Tienda actualizada correctamente.',
    'eliminada'   => 'Tienda eliminada correctamente.',
];
$msg = $mensajes[$_GET['msg'] ?? ''] ?? null;

include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Tiendas</h2>
    <a href="crear.php" class="btn btn-success">Nueva tienda</a>
</div>

<?php if ($msg): ?>
    <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Nombre</th><th>Dirección</th><th>Ciudad</th>
                <th>Estado</th><th>País</th><th>C.P.</th><th>Términos</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tiendas as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['id_tienda']) ?></td>
                    <td><?= htmlspecialchars($t['nombre_tienda']) ?></td>
                    <td><?= htmlspecialchars($t['direcc_tienda']) ?></td>
                    <td><?= htmlspecialchars($t['ciudad']) ?></td>
                    <td><?= htmlspecialchars($t['estado']) ?></td>
                    <td><?= htmlspecialchars($t['pais']) ?></td>
                    <td><?= htmlspecialchars($t['cod_postal']) ?></td>
                    <td><?= htmlspecialchars($t['terminos']) ?></td>
                    <td>
                        <a href="editar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-primary">Editar</a>
                        <a href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-danger">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>