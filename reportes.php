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
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes de Uso - MobiTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
                <li class="nav-item"><a class="nav-link" href="apps_crud.php">Gestión de Apps</a></li>
                <li class="nav-item"><a class="nav-link active" href="reportes.php">Reportes</a></li>
            </ul>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Cerrar Sesión</a>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Reportes Estadísticos de Uso Móvil</h2>
        <button onclick="window.print()" class="btn btn-primario">🖨️ Imprimir / Guardar PDF</button>
    </div>

    // Reporte 1: horas en aplicaciones en general
    <div class="card shadow-sm mb-4">
        <div class="card-header navbar-custom text-white">
            <h5 class="mb-0">1. Horas de Uso por Aplicaciones en General</h5>
        </div>
        <div class="card-body row align-items-center">
            <div class="col-md-6">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Aplicación</th>
                            <th>Categoría</th>
                            <th>Total Horas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($repGeneral)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">No hay datos de aplicaciones disponibles.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($repGeneral as $row): ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($row['nombre_app']) ?></td>
                                    <td><?= $row['categoria'] === 'productiva' ? 'Productiva' : 'No Productiva' ?></td>
                                    <td class="fw-bold"><?= number_format((float)$row['total_horas'], 2) ?> hrs</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-6">
                <canvas id="graficaGeneral"></canvas>
            </div>
        </div>
    </div>
    // Reporte 2 y 3: Aplicaciones Productivas Contra No Productivas
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">2. Horas en Apps Productivas</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm mb-3">
                        <thead>
                            <tr>
                                <th>Aplicación</th>
                                <th>Total Horas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($repProductivas)): ?>
                                <tr>
                                    <td colspan="2" class="text-center text-muted">Sin registros en apps productivas.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($repProductivas as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['nombre_app']) ?></td>
                                        <td class="fw-bold"><?= number_format((float)$row['total_horas'], 2) ?> hrs</td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <canvas id="graficaProductivas"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">3. Horas en Apps No Productivas</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm mb-3">
                        <thead>
                            <tr>
                                <th>Aplicación</th>
                                <th>Total Horas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($repNoProductivas)): ?>
                                <tr>
                                    <td colspan="2" class="text-center text-muted">Sin registros en apps no productivas.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($repNoProductivas as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['nombre_app']) ?></td>
                                        <td class="fw-bold"><?= number_format((float)$row['total_horas'], 2) ?> hrs</td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <canvas id="graficaNoProductivas"></canvas>
                </div>
            </div>
        </div>
    </div>
    // Reporte 4: Horas En El Telefono Por Grupo De Edades
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">4. Horas en el Telefono por Grupo de Edades</h5>
        </div>
        <div class="card-body row align-items-center">
            <div class="col-md-6">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Grupo de Edad</th>
                            <th>Encuestas</th>
                            <th>Total Horas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($repEdades)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">Aún no hay encuestas registradas.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($repEdades as $row): ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($row['grupo_edad']) ?></td>
                                    <td><?= (int)$row['total_encuestados'] ?></td>
                                    <td class="fw-bold text-primary"><?= number_format((float)$row['total_horas'], 2) ?> hrs</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-6">
                <canvas id="graficaEdades"></canvas>
            </div>
        </div>
    </div>
</div>

<footer class="py-3 text-center small">
    <div class="container">
        <p class="mb-0">&copy; <?= date('Y') ?> MobiTrack - Módulo de Reportes Estadísticos</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
// Gráfica 1
new Chart(document.getElementById('graficaGeneral'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($repGeneral, 'nombre_app')) ?>,
        datasets: [{
            label: 'Horas Totales',
            data: <?= json_encode(array_map('floatval', array_column($repGeneral, 'total_horas'))) ?>,
            backgroundColor: '#1e3a8a'
        }]
    }
});

// Gráfica 2
new Chart(document.getElementById('graficaProductivas'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_column($repProductivas, 'nombre_app')) ?>,
        datasets: [{
            label: 'Horas Productivas',
            data: <?= json_encode(array_map('floatval', array_column($repProductivas, 'total_horas'))) ?>,
            backgroundColor: ['#198754', '#20c997', '#0dcaf0', '#6f42c1']
        }]
    }
});

// Gráfica 3
new Chart(document.getElementById('graficaNoProductivas'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_column($repNoProductivas, 'nombre_app')) ?>,
        datasets: [{
            label: 'Horas No Productivas',
            data: <?= json_encode(array_map('floatval', array_column($repNoProductivas, 'total_horas'))) ?>,
            backgroundColor: ['#ffc107', '#fd7e14', '#dc3545', '#d63384']
        }]
    }
});

// Gráfica 4
new Chart(document.getElementById('graficaEdades'), {
    type: 'pie',
    data: {
        labels: <?= json_encode(array_column($repEdades, 'grupo_edad')) ?>,
        datasets: [{
            label: 'Horas por Edad',
            data: <?= json_encode(array_map('floatval', array_column($repEdades, 'total_horas'))) ?>,
            backgroundColor: ['#1e3a8a', '#3b82f6', '#10b981', '#f59e0b']
        }]
    }
});
</script>
</body>
</html>