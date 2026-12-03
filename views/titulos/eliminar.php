<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$id = $_GET['id'] ?? ($_POST['id_titulo'] ?? '');
$titulo = $tituloModel->getById($id);
if (!$titulo) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tituloModel->delete($id);
    header('Location: index.php?msg=eliminado');
    exit;
}

include __DIR__ . '/../../includes/header.php';
?>
<h2>Eliminar título</h2>
<div class="alert alert-warning">
    ¿Seguro que deseas eliminar el título <strong><?= htmlspecialchars($titulo['titulo']) ?></strong>
    (ID <?= htmlspecialchars($titulo['id_titulo']) ?>)? Esta acción no se puede deshacer.
</div>
<form method="POST">
    <input type="hidden" name="id_titulo" value="<?= htmlspecialchars($titulo['id_titulo']) ?>">
    <button type="submit" class="btn btn-danger">Sí, eliminar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>
<?php include __DIR__ . '/../../includes/footer.php'; ?>