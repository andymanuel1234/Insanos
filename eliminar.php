<?php
session_start();

$host = "192.168.1.231";
$user = "root";
$password = "12345";
$database = "insanos";

$conexion = new mysqli($host, $user, $password, $database);

if (isset($_POST['eliminar'])) {
    $idEliminar = intval($_POST['id']);
    if ($conexion->query("DELETE FROM integrantes WHERE ID=$idEliminar")) {
        $_SESSION['msg'] = "✅ Usuario eliminado correctamente";
    } else {
        $_SESSION['msg'] = "❌ Error al eliminar";
    }
}

header("Location: index.php");
exit;
?>
