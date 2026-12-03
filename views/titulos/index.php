<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();

$mensajes = [
    'creado'      => 'Título creado correctamente.',
    'actualizado' => 'Título actualizado correctamente.',
    'eliminado'   => 'Título eliminado correctamente.',
];
$msg = $mensajes[$_GET['msg'] ?? ''] ?? null;

include __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Títulos</h2>
    <a href="crear.php" class="btn btn-success">Nuevo título</a>
</div>

<?php if ($msg): ?>
    <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Título</th><th>Tipo</th><th>Editorial</th>
                <th>Precio</th><th>Ventas</th><th>Publicado</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($titulos as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['id_titulo']) ?></td>
                    <td><?= htmlspecialchars($t['titulo']) ?></td>
                    <td><?= htmlspecialchars($t['tipo']) ?></td>
                    <td><?= htmlspecialchars($t['nombre_pub'] ?? 'Sin editorial') ?></td>
                    <td><?= $t['precio'] !== null ? '$' . number_format((float) $t['precio'], 2) : '-' ?></td>
                    <td><?= htmlspecialchars((string) ($t['total_ventas'] ?? '-')) ?></td>
                    <td><?= htmlspecialchars(substr($t['fecha_pub'], 0, 10)) ?></td>
                    <td>
                        <a href="editar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-sm btn-primary">Editar</a>
                        <a href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-sm btn-danger">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>