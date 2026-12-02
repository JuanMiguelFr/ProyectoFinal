<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MobiTrack - Encuesta sobre Uso de Dispositivos Móviles</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>


<nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center fw-bold" href="index.php">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-2">
                <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                <line x1="12" y1="18" x2="12.01" y2="18"></line>
            </svg>
            <span>MobiTrack Encuestas</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navPrincipal">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active" href="index.php">Realizar Encuesta</a></li>
                <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link text-warning fw-semibold" href="admin/dashboard.php">Panel Admin</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center">
                <?php if (isset($_SESSION['id_usuario'])): ?>
                    <span class="text-white me-3 small">Hola, <strong><?= htmlspecialchars($_SESSION['nombre']) ?></strong></span>
                    <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar Sesión</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light btn-sm me-2">Iniciar Sesión</a>
                    <a href="registro.php" class="btn btn-light btn-sm text-primary fw-semibold">Registrarse</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>