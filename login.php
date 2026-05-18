<?php

session_start();

include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = trim($_POST['correo']);

    $password = trim($_POST['password']);

    if (
        empty($correo) ||
        empty($password)
    ) {

        $mensaje =
        "Todos los campos son obligatorios";

    } else {

        $stmt = $conn->prepare(
        "SELECT * FROM usuarios WHERE correo = ?"
        );

        $stmt->bind_param("s", $correo);

        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($resultado->num_rows == 1) {

            $usuario =
            $resultado->fetch_assoc();

            if (
                password_verify(
                    $password,
                    $usuario['password']
                )
            ) {

                $_SESSION['usuario_id'] =
                $usuario['id'];

                $_SESSION['usuario_nombre'] =
                $usuario['nombre'];

                header(
                "Location: perfil.php"
                );

                exit();

            } else {

                $mensaje =
                "Contraseña incorrecta";
            }

        } else {

            $mensaje =
            "Correo no encontrado";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="css/estilos.css">

</head>
<body>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow-lg">

                <div class="card-body">

                    <h2 class="text-center mb-4">
                        Iniciar Sesión
                    </h2>

                    <?php if($mensaje != "") { ?>

                        <div class="alert alert-warning">

                            <?php echo $mensaje; ?>

                        </div>

                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Correo
                            </label>

                            <input type="email"
                                   name="correo"
                                   class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Contraseña
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control">

                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">

                            Ingresar

                        </button>

                    </form>

                    <div class="text-center mt-3">

                        <a href="registro.php"
                           class="link">

                            Crear cuenta

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>