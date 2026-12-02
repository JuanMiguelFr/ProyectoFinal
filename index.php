<?php
require 'conexion.php';
require 'auth.php';
verificarSesion('login.php');


$errores = [];
$exito   = "";


// Consultar aplicaciones activas
$apps = $pdo->query("SELECT id_app, nombre_app, categoria FROM aplicaciones WHERE activa = 1 ORDER BY nombre_app ASC")->fetchAll();


// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $horasRecibidas = $_POST['horas'] ?? [];
    $datosValidos   = [];
    $sumaTotalHoras = 0;


    foreach ($apps as $app) {
        $id = $app['id_app'];
        $valor = $horasRecibidas[$id] ?? '';


        if ($valor === '' || !is_numeric($valor)) {
            $errores[] = "Debes ingresar un valor numérico válido para " . $app['nombre_app'] . " (escribe 0 si no la usas).";
        } else {
            $horas = floatval($valor);
            if ($horas < 0 || $horas > 24) {
                $errores[] = "Las horas de " . $app['nombre_app'] . " deben estar entre 0 y 24.";
            } else {
                $sumaTotalHoras += $horas;
                if ($horas > 0) {
                    $datosValidos[$id] = $horas;
                }
            }
        }
    }


    if (empty($errores) && empty($datosValidos)) {
        $errores[] = "Debes registrar al menos una aplicación con mayor a 0 horas de uso.";
    }
    if ($sumaTotalHoras > 24) {
        $errores[] = "La suma total de horas diarias ($sumaTotalHoras hrs) no puede superar las 24 horas del día.";
    }


    if (empty($errores)) {
        try {
            $pdo->beginTransaction();


            $stmtEncuesta = $pdo->prepare("INSERT INTO encuestas (id_usuario) VALUES (?)");
            $stmtEncuesta->execute([$_SESSION['id_usuario']]);
            $idEncuesta = $pdo->lastInsertId();


            $stmtDetalle = $pdo->prepare("INSERT INTO detalle_encuesta (id_encuesta, id_app, horas_diarias) VALUES (?, ?, ?)");
            foreach ($datosValidos as $idApp => $horas) {
                $stmtDetalle->execute([$idEncuesta, $idApp, $horas]);
            }


            $pdo->commit();
            $exito = "¡Gracias por participar! Tus respuestas se han guardado correctamente.";
        } catch (Exception $e) {
            $pdo->rollBack();
            $errores[] = "Ocurrió un error al guardar la encuesta. Inténtalo de nuevo.";
        }
    }
}


include 'menu.php';
?>


<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-encuesta shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-2">
                        <img src="https://flaticon.com" alt="Uso móvil" width="55" class="me-3">
                        <div>
                            <h3 class="fw-bold mb-1">Encuesta sobre el Uso de Dispositivos Móviles</h3>
                            <p class="text-muted mb-0">Indica cuántas horas al día dedicas aproximadamente a cada aplicación.</p>
                        </div>
                    </div>
                </div>
            </div>


            <?php if (!empty($errores)): ?>
                <div class="alert alert-danger shadow-sm">
                    <h6 class="fw-bold">Por favor corrige los siguientes errores:</h6>
                    <ul class="mb-0">
                        <?php foreach ($errores as $err): ?>
                            <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>


            <?php if ($exito): ?>
                <div class="alert alert-success shadow-sm">
                    <h5 class="fw-bold mb-1">¡Registro completado!</h5>
                    <p class="mb-0"><?= htmlspecialchars($exito) ?></p>
                </div>
            <?php endif; ?>


            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <?php if (empty($apps)): ?>
                        <div class="alert alert-warning mb-0">No hay aplicaciones activas disponibles en este momento.</div>
                    <?php else: ?>
                        <form method="POST" action="index.php" id="formEncuesta" novalidate>
                            <div class="alert alert-info py-2 small">
                                <strong>Instrucciones:</strong> Escribe <strong>0</strong> en las aplicaciones que no utilices. Puedes usar decimales (ejemplo: <strong>1.5</strong> para una hora y media).
                            </div>


                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Aplicación</th>
                                            <th>Categoría</th>
                                            <th style="width: 180px;">Horas al día *</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($apps as $app): ?>
                                            <tr>
                                                <td class="fw-semibold"><?= htmlspecialchars($app['nombre_app']) ?></td>
                                                <td>
                                                    <?php if ($app['categoria'] === 'productiva'): ?>
                                                        <span class="badge bg-success-subtle text-success border border-success">Productiva</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning-subtle text-dark border border-warning">No Productiva</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="input-group">
                                                        <input type="number" 
                                                               name="horas[<?= $app['id_app'] ?>]" 
                                                               class="form-control input-horas" 
                                                               step="0.1" min="0" max="24" 
                                                               value="<?= htmlspecialchars($_POST['horas'][$app['id_app']] ?? '0') ?>" 
                                                               required>
                                                        <span class="input-group-text">hrs</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>


                            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                <div>
                                    <span class="text-muted">Total acumulado:</span>
                                    <strong id="contadorHoras" class="fs-5 text-primary ms-1">0.0 hrs</strong>
                                </div>
                                <button type="submit" class="btn btn-primario btn-lg px-4">Enviar Encuesta</button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', () => {
    const inputs = document.querySelectorAll('.input-horas');
    const contador = document.getElementById('contadorHoras');
    const form = document.getElementById('formEncuesta');


    function actualizarSuma() {
        let total = 0;
        inputs.forEach(input => {
            const val = parseFloat(input.value);
            if (!isNaN(val) && val >= 0) total += val;
        });
        contador.textContent = total.toFixed(1) + ' hrs';
        contador.className = total > 24 ? 'fs-5 text-danger fw-bold ms-1' : 'fs-5 text-primary fw-bold ms-1';
        return total;
    }


    inputs.forEach(input => input.addEventListener('input', actualizarSuma));
    actualizarSuma();


    if (form) {
        form.addEventListener('submit', (e) => {
            const total = actualizarSuma();
            if (total <= 0) {
                e.preventDefault();
                alert('Por favor ingresa al menos una aplicación con más de 0 horas de uso.');
            } else if (total > 24) {
                e.preventDefault();
                alert('La suma total de horas (' + total.toFixed(1) + ' hrs) no puede superar las 24 horas del día.');
            }
        });
    }
});
</script>


<?php include 'footer.php'; ?>