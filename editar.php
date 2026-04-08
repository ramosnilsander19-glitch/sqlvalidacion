<?php
$conexion = mysqli_connect("localhost", "root", "", "utesa");

$id = $_GET['id'];

$resultado = mysqli_query($conexion, "SELECT * FROM estudiantes WHERE id_estudiante=$id");
$fila = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="col-lg-8 p-4 border rounded bg-white">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 mb-0">Editar estudiante</h2>
            <a href="estudiantes.php" class="btn btn-outline-secondary">Volver</a>
        </div>

        <form action="update.php" method="post">
            <input type="hidden" name="id" value="<?php echo $fila['id_estudiante']; ?>">

            <input class="form-control mb-3" type="text" name="nombre" value="<?php echo $fila['nombre']; ?>">
            <input class="form-control mb-3" type="text" name="apellido" value="<?php echo $fila['apellido']; ?>">
            <input class="form-control mb-3" type="email" name="correo" value="<?php echo $fila['correo']; ?>">
            <input class="form-control mb-3" type="text" name="matricula" value="<?php echo $fila['matricula']; ?>">
            <input class="form-control mb-3" type="text" name="telefono" value="<?php echo $fila['telefono']; ?>">

            <button class="btn btn-outline-dark">Guardar cambios</button>
        </form>
    </div>
</div>

</body>
</html>