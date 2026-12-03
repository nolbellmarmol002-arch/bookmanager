<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? ($_POST['id_tienda'] ?? '');
$tienda = $tiendaModel->getById($id);
if (!$tienda) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tiendaModel->delete($id);
    header('Location: index.php?msg=eliminada');
    exit;
}

include __DIR__ . '/../../includes/header.php';
?>
<h2>Eliminar tienda</h2>
<div class="alert alert-warning">
    ¿Seguro que deseas eliminar la tienda <strong><?= htmlspecialchars($tienda['nombre_tienda']) ?></strong>
    (ID <?= htmlspecialchars($tienda['id_tienda']) ?>)? Esta acción no se puede deshacer.
</div>
<form method="POST">
    <input type="hidden" name="id_tienda" value="<?= htmlspecialchars($tienda['id_tienda']) ?>">
    <button type="submit" class="btn btn-danger">Sí, eliminar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>
<?php include __DIR__ . '/../../includes/footer.php'; ?>