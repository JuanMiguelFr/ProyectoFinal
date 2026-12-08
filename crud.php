<?php
require '../config/conexion.php';
require '../includes/auth.php';
verificarAdmin();


$mensaje = "";
$error   = "";

if (isset($_GET['eliminar'])) {
    $idEliminar = filter_input(INPUT_GET, 'eliminar', FILTER_VALIDATE_INT);
    if ($idEliminar) {
        try {
            $stmt = $pdo->prepare("DELETE FROM aplicaciones WHERE id_app = ?");
            $stmt->execute([$idEliminar]);
            $mensaje = "Aplicacion eliminada correctamente.";
        } catch (PDOException $e) {
            $error = "No se puede eliminar la aplicacion porque ya tiene registros en encuestas. Puedes ocultarla editándola.";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_app    = filter_input(INPUT_POST, 'id_app', FILTER_VALIDATE_INT);
    $nombre    = trim($_POST['nombre_app'] ?? '');
    $categoria = $_POST['categoria'] ?? '';
    $activa    = isset($_POST['activa']) ? 1 : 0;

    if (empty($nombre)) {
        $error = "El nombre de la aplicación es obligatorio.";
    } elseif (!in_array($categoria, ['productiva', 'no_productiva'])) {
        $error = "Selecciona una categoría valida.";
    } else {
        try {
            if ($id_app) {
                $stmt = $pdo->prepare("UPDATE aplicaciones SET nombre_app = ?, categoria = ?, activa = ? WHERE id_app = ?");
                $stmt->execute([$nombre, $categoria, $activa, $id_app]);
                $mensaje = "Aplicación actualizada con éxito.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO aplicaciones (nombre_app, categoria, activa) VALUES (?, ?, ?)");
                $stmt->execute([$nombre, $categoria, $activa]);
                $mensaje = "Aplicación agregada con éxito.";
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "Ya existe una aplicación registrada con ese nombre.";
            } else {
                $error = "Error al guardar en la base de datos.";
            }
        }
    }
}

$appEditar = null;
if (isset($_GET['editar'])) {
    $idEditar = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT);
    if ($idEditar) {
        $stmt = $pdo->prepare("SELECT * FROM aplicaciones WHERE id_app = ?");
        $stmt->execute([$idEditar]);
        $appEditar = $stmt->fetch();
    }
}

$aplicaciones = $pdo->query("SELECT * FROM aplicaciones ORDER BY nombre_app ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Apps - MobiTrack</title>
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
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link active" href="apps_crud.php">Gestión de Apps</a></li>
                <li class="nav-item"><a class="nav-link" href="reportes.php">Reportes</a></li>
            </ul>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Cerrar Sesión</a>
        </div>
    </div>
</nav>