<?php
$conexion = mysqli_connect("localhost", "root", "", "utesa") or die("Error en la conexión");

$nombre = $_POST["nombre"];
$apellido = $_POST["apellido"]; 
$correo = $_POST["correo"];
$matricula = $_POST["matricula"];   
$telefono = $_POST["telefono"];

mysqli_query($conexion, "INSERT INTO estudiantes (nombre, apellido, correo, matricula, telefono)
VALUES ('$nombre', '$apellido', '$correo', '$matricula', '$telefono')")
or die("Error al insertar los datos");

mysqli_close($conexion);
header("Location: estudiantes.php");
exit();
?>