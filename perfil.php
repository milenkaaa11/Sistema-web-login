<?php

session_start();

include("conexion.php");

if (!isset($_SESSION['usuario_id'])) {

    header("Location: login.php");

    exit();
}

$idUsuario = $_SESSION['usuario_id'];

$stmt = $conn->prepare(
"SELECT * FROM usuarios WHERE id = ?"
);

$stmt->bind_param("i", $idUsuario);

$stmt->execute();

$resultado = $stmt->get_result();

$usuario = $resultado->fetch_assoc();

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST['nombre']);

    $correo = trim($_POST['correo']);

    if (
        empty($nombre) ||
        empty($correo)
    ) {

        $mensaje =
        "Todos los campos son obligatorios";

    } else {

        $stmt = $conn->prepare(
        "UPDATE usuarios
        SET nombre=?, correo=?
        WHERE id=?"
        );

        $stmt->bind_param(
        "ssi",
        $nombre,
        $correo,
        $idUsuario
        );

        if ($stmt->execute()) {

            $mensaje =
            "Datos actualizados correctamente";

            $stmt = $conn->prepare(
            "SELECT * FROM usuarios WHERE id=?"
            );

            $stmt->bind_param(
            "i",
            $idUsuario
            );

            $stmt->execute();

            $resultado =
            $stmt->get_result();

            $usuario =
            $resultado->fetch_assoc();

        } else {

            $mensaje =
            "Error al actualizar";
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

    <title>Perfil</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="css/estilos.css">

</head>
<body>

<div class="container">

    <div class="card shadow-lg">

        <div class="card-body">

            <h2>
                Bienvenido,
                <?php echo $usuario['nombre']; ?>
            </h2>

            <p>

                <strong>Correo:</strong>

                <?php echo $usuario['correo']; ?>

            </p>

            <p>

                <strong>Rol:</strong>

                <?php echo $usuario['rol']; ?>

            </p>

            <?php if($mensaje != "") { ?>

                <div class="alert alert-info">

                    <?php echo $mensaje; ?>

                </div>

            <?php } ?>

            <hr>

            <h4>
                Actualizar Datos
            </h4>

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">
                        Nombre
                    </label>

                    <input type="text"
                           name="nombre"
                           class="form-control"
                           value="<?php
                           echo $usuario['nombre'];
                           ?>">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Correo
                    </label>

                    <input type="email"
                           name="correo"
                           class="form-control"
                           value="<?php
                           echo $usuario['correo'];
                           ?>">

                </div>

                <button type="submit"
                        class="btn btn-primary">

                    Actualizar

                </button>

            </form>

            <?php
            if($usuario['rol'] == 'admin') {
            ?>

                <div class="alert alert-dark mt-4">

                    <h4>
                        Panel Administrador
                    </h4>

                    <p>
                        Bienvenido administrador
                    </p>

                </div>

            <?php } ?>

            <a href="cambiar_password.php"
               class="btn btn-warning mt-3">

                Cambiar Contraseña

            </a>

            <a href="logout.php"
               class="btn btn-danger mt-3">

                Cerrar Sesión

            </a>

        </div>

    </div>

</div>

</body>
</html>