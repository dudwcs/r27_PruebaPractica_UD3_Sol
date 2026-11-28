<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body>
    <h1>Listado de Estudiantes</h1>
       <a href="logout.php" class="btn btn-outline-danger">Cerrar sesión</a>
    <?php
    require_once 'util.php';
    require_once 'conexion.php';
    try {
        $estudiantes = buscarEstudiantes();
        mostrarEstudiantes($estudiantes);
    } catch (Exception $e) {
      //  error_log("Error al obtener los estudiantes: " . $e->getMessage());
    //  echo "<p>Error al obtener los estudiantes: " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<p>Error al obtener los estudiantes: </p>";
    }

    ?>

</body>

</html>