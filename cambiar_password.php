<?php

// Inicio de sesión del usuario
session_start();

// Conexión a la base de datos
include("conexion.php");

// Verificar si el usuario inició sesión
if (!isset($_SESSION['usuario_id'])) {

    header("Location: login.php");

    exit();
}

// Variable para mensajes
$mensaje = "";

// Verificar envío del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Obtener datos ingresados
    $actual = trim($_POST['actual']);

    $nueva = trim($_POST['nueva']);

    $confirmar = trim($_POST['confirmar']);

    // Obtener id del usuario
    $idUsuario = $_SESSION['usuario_id'];

    // Consulta para obtener contraseña actual
    $stmt = $conn->prepare( "SELECT password FROM usuarios WHERE id = ?" );
    
    // Reemplazar parámetro
    $stmt->bind_param(
        "i",
        $idUsuario
    );

    // Ejecutar consulta
    $stmt->execute();

    // Obtener resultado
    $resultado = $stmt->get_result();

    // Obtener datos usuario
    $usuario = $resultado->fetch_assoc();

    // Verificar contraseña actual
    if (
        password_verify(
            $actual,
            $usuario['password']
        )
    ) {

        // Verificar si las nuevas contraseñas coinciden
        if ($nueva == $confirmar) {

            // Crear hash seguro
            $nuevaHash = password_hash(
                $nueva,
                PASSWORD_DEFAULT
            );

            // Actualizar contraseña
         $stmt = $conn->prepare("UPDATE usuarios SET password = ? WHERE id = ?");


            // Reemplazar parámetros
            $stmt->bind_param(
                "si",
                $nuevaHash,
                $idUsuario
            );

            // Ejecutar actualización
            if ($stmt->execute()) {

                $mensaje =
                "Contraseña actualizada correctamente";

            } else {

                $mensaje =
                "Error al actualizar";
            }

        } else {

            $mensaje =
            "Las nuevas contraseñas no coinciden";
        }

    } else {

        $mensaje =
        "La contraseña actual es incorrecta";
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Cambiar Contraseña</title>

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
                        Cambiar Contraseña
                    </h2>

                    <?php if($mensaje != "") { ?>

                        <div class="alert alert-info">

                            <?php echo $mensaje; ?>

                        </div>

                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Contraseña Actual
                            </label>

                            <input type="password"
                                   name="actual"
                                   class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nueva Contraseña
                            </label>

                            <input type="password"
                                   name="nueva"
                                   class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Confirmar Nueva Contraseña
                            </label>

                            <input type="password"
                                   name="confirmar"
                                   class="form-control">

                        </div>

                        <button type="submit"
                                class="btn btn-warning w-100">

                            Cambiar Contraseña

                        </button>

                    </form>

                    <div class="text-center mt-3">

                        <a href="perfil.php"
                           class="link">

                            Volver al Perfil

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>