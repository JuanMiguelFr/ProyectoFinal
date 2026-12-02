<?php
require 'conexion.php';
require 'auth.php';
verificarAdmin();

// Reporte 1
$repGeneral = $pdo->query("
    SELECT a.nombre_app, a.categoria, COALESCE(SUM(d.horas_diarias), 0) AS total_horas
    FROM aplicaciones a
    LEFT JOIN detalle_encuesta d ON a.id_app = d.id_app
    GROUP BY a.id_app, a.nombre_app, a.categoria
    ORDER BY total_horas DESC
")->fetchAll();