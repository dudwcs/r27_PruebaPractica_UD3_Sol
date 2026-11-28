<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenida</title>
     <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="container">
    <?php
    session_start();
    if(!isset($_SESSION['usuario'])) {
        header("Location: login.php");
        exit();
    }
    ?>
    <h1>Bienvenid@ <?= htmlspecialchars($_SESSION['usuario']) ?></h1>
    <a href="listado.php" class="btn btn-outline-primary">Listado de estudiantes</a>

    <?php
    if(!isset($_COOKIE["esNuevoAcceso"])){
        setcookie("esNuevoAcceso", 1, time() + 60 * 60 * 24 * 365);
    }
    ?>
</body>
</html>