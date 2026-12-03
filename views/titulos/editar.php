<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);

$id = $_GET['id'] ?? '';
$datos = $tituloModel->getById($id);
if (!$datos) {
    header('Location: index.php');
    exit;
}
$publicadores = $tituloModel->getPublicadores();
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST;
    $datos['id_titulo'] = $id;
    if ($tituloModel->update($id, $_POST)) {
        header('Location: index.php?msg=actualizado');
        exit;
    }
    $errores = $tituloModel->getErrores();
}

$esNuevo = false;
include __DIR__ . '/../../includes/header.php';
?>
<h2>Editar título</h2>
<?php include __DIR__ . '/_form.php'; ?>
<?php include __DIR__ . '/../../includes/footer.php'; ?>