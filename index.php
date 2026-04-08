<?php
$conexion = mysqli_connect("localhost", "root", "", "utesa") or die("Error en la conexión");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tabla de estudiantes</title>
</head>
<body>
 
<form action="insertar.php" method="post">

<div>
    <label for="nombre">Nombre:</label>
    <input type="text" name="nombre" id="nombre">   
</div>

<div>
    <label for="apellido">Apellido:</label>
    <input type="text" name="apellido" id="apellido">   
</div>

<div>   
    <label for="correo">Correo:</label>
    <input type="text" name="correo" id="correo">
</div>

<div>   
    <label for="matricula">Matrícula:</label>
    <input type="text" name="matricula" id="matricula">
</div>

<div>
    <label for="telefono">Teléfono:</label>
    <input type="text" name="telefono" id="telefono">
</div>

<div>
    <button type="submit">Registrar</button>
</div>

</form>

</body>
</html>