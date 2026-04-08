<?php
$conexion = mysqli_connect("localhost", "root", "", "utesa") or die("Error en la conexión");

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    mysqli_query($conexion, "DELETE FROM estudiantes WHERE id_estudiante = $id") or die("Error al eliminar el estudiante");
}

mysqli_close($conexion);
header("Location: estudiantes.php");
exit();
?>