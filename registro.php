<?php

include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cedula = trim($_POST['cedula']);

    $nombre = trim($_POST['nombre']);

    $correo = trim($_POST['correo']);

    $password = trim($_POST['password']);

    if (
        empty($cedula) ||
        empty($nombre) ||
        empty($correo) ||
        empty($password)
    ) {

        $mensaje = "Todos los campos son obligatorios";

    } else {

        $stmt = $conn->prepare(
        "SELECT * FROM usuarios WHERE correo = ?"
        );

        $stmt->bind_param("s", $correo);

        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {

            $mensaje = "El correo ya existe";

        } else {

            $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
            "INSERT INTO usuarios
            (cedula, nombre, correo, password)
            VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
            "ssss",
            $cedula,
            $nombre,
            $correo,
            $passwordHash
            );

            if ($stmt->execute()) {

                $mensaje =
                "Usuario registrado correctamente";

            } else {

                $mensaje =
                "Error al registrar";
            }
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

    <title>Registro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="css/estilos.css">

</head>
<body>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow-lg">

                <div class="card-body">

                    <h2 class="text-center mb-4">
                        Registro de Usuario
                    </h2>

                    <?php if($mensaje != "") { ?>

                        <div class="alert alert-info">

                            <?php echo $mensaje; ?>

                        </div>

                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Cédula
                            </label>

                            <input type="text"
                                   name="cedula"
                                   class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nombre
                            </label>

                            <input type="text"
                                   name="nombre"
                                   class="form-control">

                        </div>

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
                                class="btn btn-success w-100">

                            Registrarse

                        </button>

                    </form>

                    <div class="text-center mt-3">

                        <a href="login.php"
                           class="link">

                            Ya tengo cuenta

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>