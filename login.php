<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body>
    <?php
    require_once 'conexion.php';
    require_once 'util.php';
    if (isset($_POST['email'], $_POST['password'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];


        try {
            $con = getConnection();
            $resultado_login = buscarUsuarioSol($con, $email);

            if (!empty($resultado_login)) {
                //continuar con la verificación de la contraseña
                if (password_verify($password, $resultado_login['password'])) {
                    session_start();
                    $_SESSION['usuario'] = $email;
                    if (isset($_COOKIE["esNuevoAcceso"])) {
                        header('Location: listado.php');
                        exit();
                    } else {
                        header('Location: bienvenida.php');
                        exit();
                    }

                } else {
                    session_start();
                    $_SESSION['error_login'] = "El email y/o contraseña no son correctos.";
                    header("Location: login.php");
                    exit();
                }
            } else {
                session_start();
                $_SESSION['error_login'] = "Usuario no encontrado o no activo.";
                header("Location: login.php");
                exit();
            }
        } catch (Exception $e) {
            session_start();
            $_SESSION['error_login'] = "Error al conectar con la base de datos: " . $e->getMessage();
            header("Location: index.php");
            exit();
        }
    }
    ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">

                <h1 class="text-center mb-4">Iniciar sesión</h1>
                <?php
                session_start();

                if (isset($_SESSION['error_login'])):
                    ?>
                    <div class="alert alert-danger" role="alert">
                        <?= htmlspecialchars($_SESSION['error_login']) ?>
                    </div>
                    <?php
                    unset($_SESSION['error_login']);
                endif;
                ?>

                <form action="login.php" method="POST">

                    <div class="mb-3">
                        <label for="email" class="form-label">Email usuario</label>
                        <input type="email" class="form-control" name="email" id="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" name="password" id="password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Entrar
                    </button>

                </form>

            </div>
        </div>
    </div>

</body>

</html>