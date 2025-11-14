<?php
require_once('codes/conexion.inc');

$Accion_Formulario = $_SERVER['PHP_SELF'];

if (isset($_POST['txtUsua']) && isset($_POST['txtContra'])) {

    $usuario = $_POST['txtUsua'];
    $contra = $_POST['txtContra'];

    // Validar si el usuario ya existe
    $sqlValida = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
    $resValida = mysqli_query($conex, $sqlValida);

    if (mysqli_num_rows($resValida) > 0) {
        echo "<script>alert('El usuario ya existe, elija otro.');</script>";
    } else {
        // Insertar usuario con SHA-256
        $sqlIns = "INSERT INTO usuarios (usuario, contra)
                   VALUES ('$usuario', SHA2('$contra', 256))";

        mysqli_query($conex, $sqlIns) or die(mysqli_error($conex));

        echo "<script>alert('Registro exitoso, ahora puede iniciar sesión.');</script>";
        echo "<script>location.href='login.php';</script>";
        exit();
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <?php include_once('sections/head.inc'); ?>
    <title>Registro de Usuario</title>
</head>
<body class="container-fluid">

<header class="row">
    <?php include_once('sections/header.inc'); ?>
</header>

<main class="row contenido">
    <div class="login">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Registrarse</h4>
            </div>
            <div class="card-body">
                <form action="<?php echo $Accion_Formulario; ?>" method="post">
                    <table class="table">
                        <tbody>
                            <tr>
                                <td align="right"><strong>Usuario:</strong></td>
                                <td><input type="text" name="txtUsua" maxlength="15" required></td>
                            </tr>

                            <tr>
                                <td align="right"><strong>Contraseña:</strong></td>
                                <td><input type="password" name="txtContra" maxlength="15" required></td>
                            </tr>

                            <tr>
                                <td colspan="2" align="center">
                                    <input type="submit" value="Registrar" class="btn btn-primary">
                                    <a href="login.php" class="btn btn-secondary">Cancelar</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </form>
            </div>
        </div>
    </div>
</main>

<footer class="row pie">
    <?php include_once('sections/foot.inc'); ?>
</footer>

</body>
</html>
