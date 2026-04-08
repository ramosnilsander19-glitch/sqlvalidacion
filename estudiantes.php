<?php
$conexion = mysqli_connect("localhost", "root", "", "utesa") or die("Error en la conexión");
$resultado = mysqli_query($conexion, "SELECT * FROM estudiantes ORDER BY id_estudiante ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Tabla de estudiantes</title>
</head>
<body>
    <div class="container mt-5">
        <div class="p-4 border rounded bg-white">
            <h1 class="h3 mb-4">Tabla de estudiantes</h1>

            <table class="table table-striped table-bordered align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Correo</th>
                    <th>Matrícula</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
                    <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
                        <tr>
                            <th><?php echo (int) $fila['id_estudiante']; ?></th>
                            <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($fila['apellido']); ?></td>
                            <td><?php echo htmlspecialchars($fila['correo']); ?></td>
                            <td><?php echo htmlspecialchars($fila['matricula']); ?></td>
                            <td><?php echo htmlspecialchars($fila['telefono']); ?></td>
                            <td>
                                <a href="editar.php?id=<?php echo (int) $fila['id_estudiante']; ?>">Editar</a>
                                <a href="eliminar.php?id=<?php echo (int) $fila['id_estudiante']; ?>" onclick="return confirm('¿Seguro que quieres eliminar este estudiante?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">No hay estudiantes registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="mt-3">
            <a href="index.php" class="btn btn-success">Insertar</a>
        </div>
        </div>
    </div>

<?php mysqli_close($conexion); ?>

</body>
</html>