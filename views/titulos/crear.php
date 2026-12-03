<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();
$datos = [];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST;
    if ($tituloModel->create($_POST)) {
        header('Location: index.php?msg=creado');
        exit;
    }
    $errores = $tituloModel->getErrores();
}

$esNuevo = true;
include __DIR__ . '/../../includes/header.php';
?>
<h2>Nuevo título</h2>
<?php include __DIR__ . '/_form.php'; ?>
<?php include __DIR__ . '/../../includes/footer.php'; ?>