<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? '';
$datos = $tiendaModel->getById($id);
if (!$datos) {
    header('Location: index.php');
    exit;
}
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST;
    $datos['id_tienda'] = $id;
    if ($tiendaModel->update($id, $_POST)) {
        header('Location: index.php?msg=actualizada');
        exit;
    }
    $errores = $tiendaModel->getErrores();
}

$esNuevo = false;
include __DIR__ . '/../../includes/header.php';
?>
<h2>Editar tienda</h2>
<?php include __DIR__ . '/_form.php'; ?>
<?php include __DIR__ . '/../../includes/footer.php'; ?>