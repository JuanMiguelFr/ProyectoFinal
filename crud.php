php
<?php
require 'conexion.php';
require 'auth.php';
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
                $error = "Ya existe una aplicacion registrada con ese nombre.";
            } else {
                $error = "Error al guardar en la base de datos.";
            }
        }
    }
}