<?php
require 'conexion.php';
require 'auth.php';
verificarAdmin();

$totalUsuarios  = $pdo->query("SELECT COUNT(*) FROM usuarios WHERE rol = 'usuario'")->fetchColumn();
$totalEncuestas = $pdo->query("SELECT COUNT(*) FROM encuestas")->fetchColumn();
$totalApps      = $pdo->query("SELECT COUNT(*) FROM aplicaciones")->fetchColumn();
$totalHoras     = $pdo->query("SELECT COALESCE(SUM(horas_diarias), 0) FROM detalle_encuesta")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - MobiTrack</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">📱 MobiTrack Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuAdmin">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuAdmin">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active" href="dashboard.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="apps_crud.php">Gestión de Apps</a></li>
                <li class="nav-item"><a class="nav-link" href="reportes.php">Reportes</a></li>
            </ul>
            <span class="navbar-text text-white me-3 small">Hola, <strong><?= htmlspecialchars($_SESSION['nombre']) ?></strong></span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Cerrar Sesión</a>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <h2 class="fw-bold mb-4">Resumen General del Sistema</h2>