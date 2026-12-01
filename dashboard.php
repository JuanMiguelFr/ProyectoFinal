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