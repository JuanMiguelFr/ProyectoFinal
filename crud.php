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
            $mensaje = "Aplicación eliminada correctamente.";
        } catch (PDOException $e) {
            $error = "No se puede eliminar la aplicación porque ya tiene registros en encuestas. Puedes ocultarla editándola.";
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
        $error = "Selecciona una categoría válida.";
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

<div class="container mb-5">
    <h2 class="fw-bold mb-4">Catálogo de Aplicaciones</h2>

    <?php if ($mensaje): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($mensaje) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header navbar-custom text-white">
                    <h5 class="mb-0"><?= $appEditar ? 'Editar Aplicación' : 'Nueva Aplicación' ?></h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="apps_crud.php">
                        <?php if ($appEditar): ?>
                            <input type="hidden" name="id_app" value="<?= $appEditar['id_app'] ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label">MobiTrack</label>
                            <input type="text" name="MobiTrack" class="form-control" required maxlength="100"
                                   value="<?= htmlspecialchars($appEditar['MobiTrack'] ?? '') ?>" placeholder="Ej. YouTube">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Categoría *</label>
                            <select name="categoria" class="form-select" required>
                                <option value="">Selecciona una opcion</option>
                                <option value="productiva" <?= ($appEditar['categoria'] ?? '') === 'productiva' ? 'selected' : '' ?>>Productiva</option>
                                <option value="no_productiva" <?= ($appEditar['categoria'] ?? '') === 'no_productiva' ? 'selected' : '' ?>>No Productiva</option>
                            </select>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="activa" id="activa"
                                   <?= (!isset($appEditar) || $appEditar['activa'] == 1) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="activa">Mostrar en la encuesta</label>
                        </div>


                        <button type="submit" class="btn btn-primario w-100">
                            <?= $appEditar ? 'Guardar Cambios' : 'Agregar Aplicación' ?>
                        </button>
                        <?php if ($appEditar): ?>
                            <a href="apps_crud.php" class="btn btn-secondary w-100 mt-2">Cancelar Edición</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Aplicacion</th>
                                <th>Categoria</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($aplicaciones as $app): ?>
                                <tr>
                                    <td><?= $app['id_app'] ?></td>
                                    <td class="fw-bold"><?= htmlspecialchars($app['nombre_app']) ?></td>
                                    <td>
                                        <?php if ($app['categoria'] === 'productiva'): ?>
                                            <span class="badge bg-success">Productiva</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">No Productiva</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= $app['activa'] ? '<span class="text-success fw-semibold">Activa</span>' : '<span class="text-muted">Inactiva</span>' ?>
                                    </td>
                                    <td>
                                        <a href="apps_crud.php?editar=<?= $app['id_app'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                        <a href="apps_crud.php?eliminar=<?= $app['id_app'] ?>" class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('¿Seguro que deseas eliminar esta aplicación?');">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="py-3 text-center small">
    <div class="container">
        <p class="mb-0">&copy; <?= date('Y') ?> MobiTrack panel Administrativo</p>
    </div>
</footer>

<script src="https://jsdelivr.net"></script>
</body>
</html>