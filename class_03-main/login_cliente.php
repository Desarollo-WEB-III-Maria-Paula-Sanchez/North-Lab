<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "DEBUG 0 (Inicio archivo)<br>";

require_once('codes/conexion.inc');
echo "DEBUG 1 (conexion.inc cargado correctamente)<br>";

session_start();
echo "DEBUG 2 (session_start ejecutado)<br>";

echo "DEBUG 3 (Request method: " . $_SERVER["REQUEST_METHOD"] . ")<br>";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    echo "DEBUG 4 (POST detectado)<br>";

    $email  = $_POST['txtEmail'] ?? null;
    $contra = $_POST['txtContra'] ?? null;

    echo "DEBUG 5 (Datos recibidos: Email=$email)<br>";

    // Armando query
    $sql = sprintf(
        "SELECT * FROM customers WHERE Email='%s' AND Password=SHA2('%s',256) AND Activo=1",
        $email, 
        $contra
    );

    echo "DEBUG 6 (SQL ejecutado: $sql)<br>";

    $res = mysqli_query($conex, $sql);

    if (!$res) {
        die("ERROR DEBUG SQL LOGIN: " . mysqli_error($conex));
    }

    echo "DEBUG 7 (Query ejecutada correctamente)<br>";

    $fila = mysqli_fetch_assoc($res);

    echo "DEBUG 8 (Resultado fetch: " . ($fila ? "ENCONTRADO" : "NO ENCONTRADO") . ")<br>";

    if ($fila) {

        echo "DEBUG 9 (Login correcto, creando sesiones)<br>";

        $_SESSION["cliente"] = $fila['CustomerID'];
        $_SESSION["cliente_nombre"] = $fila['ContactName'];

        echo "DEBUG 10 (Sesiones creadas, redirigiendo...)<br>";

        header("Location: index.php");
        exit;

    } else {
        echo "<script>alert('Datos incorrectos');</script>";
        echo "DEBUG ERROR: Credenciales inválidas<br>";
    }
}
?>

<!doctype html>
<html lang="es">
<head>
    <?php include_once('sections/head.inc'); ?>
    <title>Login Cliente</title>
</head>

<body class="container-fluid">

<header class="row">
    <?php include_once('sections/header.inc'); ?>
</header>

<main class="row contenido">
    <div class="login">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Acceso de Clientes</h4>
            </div>
            <div class="card-body">

                <form action="login_cliente.php" method="post">
                    <table class="table">

                        <tr>
                            <td align="right"><strong>Email:</strong></td>
                            <td><input type="email" name="txtEmail" required></td>
                        </tr>

                        <tr>
                            <td align="right"><strong>Contraseña:</strong></td>
                            <td><input type="password" name="txtContra" required></td>
                        </tr>

                        <tr>
                            <td colspan="2" align="center">
                                <input type="submit" value="Ingresar" class="btn btn-primary">
                            </td>
                        </tr>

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
