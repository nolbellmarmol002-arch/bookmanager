<?php
require_once __DIR__ . '/../config/config.php';

$ruta = $_SERVER['SCRIPT_NAME'];
$enTiendas = str_contains($ruta, '/views/tiendas/');
$enTitulos = str_contains($ruta, '/views/titulos/');
$enInicio  = !$enTiendas && !$enTitulos;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BookManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/dashboard.css" rel="stylesheet">
</head>
<body>
<div class="d-flex flex-column flex-md-row" id="wrapper">

    <!-- Sidebar -->
    <nav class="sidebar bg-dark text-white">
        <a href="<?= BASE_URL ?>/index.php" class="sidebar-brand d-flex align-items-center gap-2 text-white text-decoration-none p-3">
            <i class="bi bi-book-half fs-4"></i>
            <span class="fs-5 fw-bold">BookManager</span>
        </a>
        <hr class="my-0 border-secondary">
        <ul class="nav flex-md-column p-2 gap-1">
            <li class="nav-item">
                <a class="nav-link sidebar-link <?= $enInicio ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php">
                    <i class="bi bi-speedometer2 me-2"></i>Inicio
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link sidebar-link <?= $enTiendas ? 'active' : '' ?>" href="<?= BASE_URL ?>/views/tiendas/index.php">
                    <i class="bi bi-shop me-2"></i>Tiendas
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link sidebar-link <?= $enTitulos ? 'active' : '' ?>" href="<?= BASE_URL ?>/views/titulos/index.php">
                    <i class="bi bi-journal-bookmark me-2"></i>Títulos
                </a>
            </li>
        </ul>
    </nav>

    <!-- Content -->
    <div class="flex-grow-1 content-area">
        <header class="topbar bg-white shadow-sm px-4 py-3">
            <span class="text-muted">Sistema de Gestión de Librería</span>
        </header>
        <main class="p-4">