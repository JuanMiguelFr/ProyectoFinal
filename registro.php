<?php
session_start();
require 'conexion.php';

$errores = [];
$exito = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $correo    = trim($_POST['correo'] ?? '');
    $edad      = filter_input(INPUT_POST, 'edad', FILTER_VALIDATE_INT);
    $password  = $_POST['password'] ?? '';
    $confirmar = $_POST['confirmar_password'] ?? '';

    if (empty($nombre)) $errores[] = "El nombre es obligatorio.";
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errores[] = "Ingresa un correo electrónico válido.";
    if (!$edad || $edad < 10 || $edad > 100) $errores[] = "Ingresa una edad válida (entre 10 y 100 años).";
    if (strlen($password) < 6) $errores[] = "La contraseña debe tener al menos 6 caracteres.";
    if ($password !== $confirmar) $errores[] = "Las contraseñas no coinciden.";

    if (empty($errores)) {
        $stmt = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);
        if ($stmt->fetch()) {
            $errores[] = "Este correo ya está registrado.";
        }
    }

    if (empty($errores)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nombre, correo, password_hash, rol, edad) VALUES (?, ?, ?, 'usuario', ?)";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$nombre, $correo, $hash, $edad])) {
            $exito = "Registro exitoso. Ya puedes iniciar sesión.";
        } else {
            $errores[] = "Ocurrió un error al guardar el usuario.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Encuesta Móvil</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">Crear Cuenta</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($errores)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errores as $err): ?>
                                    <li><?= htmlspecialchars($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if ($exito): ?>
                        <div class="alert alert-success">
                            <?= htmlspecialchars($exito) ?> <a href="login.php" class="alert-link">Ir al Login</a>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="registro.php">
                        <div class="mb-3">
                            <label class="form-label">Nombre Completo *</label>
                            <input type="text" name="nombre" class="form-control" required value="<?= htmlspecialchars($nombre ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Correo Electrónico *</label>
                            <input type="email" name="correo" class="form-control" required value="<?= htmlspecialchars($correo ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Edad *</label>
                            <input type="number" name="edad" class="form-control" min="10" max="100" required value="<?= htmlspecialchars($edad ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contraseña (mín. 6 caracteres) *</label>
                            <input type="password" name="password" class="form-control" minlength="6" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirmar Contraseña *</label>
                            <input type="password" name="confirmar_password" class="form-control" minlength="6" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Registrarse</button>
                    </form>
                </div>
                <div class="card-footer text-center">
                    ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>