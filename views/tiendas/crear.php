<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$datos = [];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = $_POST;
    if ($tiendaModel->create($_POST)) {
        header('Location: index.php?msg=creada');
        exit;
    }
    $errores = $tiendaModel->getErrores();
}

$esNuevo = true;
include __DIR__ . '/../../includes/header.php';
?>
<h2>Nueva tienda</h2>
<?php include __DIR__ . '/_form.php'; ?>
<?php include __DIR__ . '/../../includes/footer.php'; ?>