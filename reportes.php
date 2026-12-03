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

// Reporte 2
$repProductivas = $pdo->query("
    SELECT a.nombre_app, COALESCE(SUM(d.horas_diarias), 0) AS total_horas
    FROM aplicaciones a
    LEFT JOIN detalle_encuesta d ON a.id_app = d.id_app
    WHERE a.categoria = 'productiva'
    GROUP BY a.id_app, a.nombre_app
    ORDER BY total_horas DESC
")->fetchAll();

// Reporte 3
$repNoProductivas = $pdo->query("
    SELECT a.nombre_app, COALESCE(SUM(d.horas_diarias), 0) AS total_horas
    FROM aplicaciones a
    LEFT JOIN detalle_encuesta d ON a.id_app = d.id_app
    WHERE a.categoria = 'no_productiva'
    GROUP BY a.id_app, a.nombre_app
    ORDER BY total_horas DESC
")->fetchAll();

// Reporte 4
$sqlEdades = "
    SELECT 
        CASE 
            WHEN u.edad < 18 THEN 'Menores de 18 años'
            WHEN u.edad BETWEEN 18 AND 25 THEN '18 a 25 años'
            WHEN u.edad BETWEEN 26 AND 40 THEN '26 a 40 años'
            ELSE 'Mayores de 40 años'
        END AS grupo_edad,
        COUNT(DISTINCT e.id_encuesta) AS total_encuestados,
        COALESCE(SUM(d.horas_diarias), 0) AS total_horas
    FROM detalle_encuesta d
    JOIN encuestas e ON d.id_encuesta = e.id_encuesta
    JOIN usuarios u ON e.id_usuario = u.id_usuario
    GROUP BY 
        CASE 
            WHEN u.edad < 18 THEN 'Menores de 18 años'
            WHEN u.edad BETWEEN 18 AND 25 THEN '18 a 25 años'
            WHEN u.edad BETWEEN 26 AND 40 THEN '26 a 40 años'
            ELSE 'Mayores de 40 años'
        END
    ORDER BY total_horas DESC
";
$repEdades = $pdo->query($sqlEdades)->fetchAll();
?>