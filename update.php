<?php
$conexion = mysqli_connect("localhost", "root", "", "utesa") or die("Error en la conexión");

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$nombre = $_POST['nombre'] ?? '';
$apellido = $_POST['apellido'] ?? '';
$correo = $_POST['correo'] ?? '';
$matricula = $_POST['matricula'] ?? '';
$telefono = $_POST['telefono'] ?? '';

if ($id > 0) {
    mysqli_query(
        $conexion,
        "UPDATE estudiantes SET nombre='$nombre', apellido='$apellido', correo='$correo', matricula='$matricula', telefono='$telefono' WHERE id_estudiante=$id"
    ) or die("Error al actualizar el estudiante");
}

mysqli_close($conexion);
header("Location: estudiantes.php");
exit();
?>