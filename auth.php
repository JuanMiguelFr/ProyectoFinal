<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function verificarSesion($rutaLogin = 'login.php') {
    if (!isset($_SESSION['id_usuario'])) {
        header("Location: $rutaLogin");
        exit;
    }
}

function verificarAdmin($rutaRedireccion = '../index.php') {
    verificarSesion('../login.php');
    if ($_SESSION['rol'] !== 'admin') {
        header("Location: $rutaRedireccion");
        exit;
    }
}
?>