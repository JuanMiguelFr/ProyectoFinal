<?php
session_start();
require 'config/conexion.php';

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
