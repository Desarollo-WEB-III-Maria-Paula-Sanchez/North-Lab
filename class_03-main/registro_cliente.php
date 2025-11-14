<?php

echo "DEBUG 0 (Inicio archivo)<br>";

require_once('codes/conexion.inc'); 
echo "DEBUG 1 (conexion.inc cargado)<br>";

$Accion_Formulario = $_SERVER['PHP_SELF'];
echo "DEBUG 2 (Despues de definir accion)<br>";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    echo "DEBUG 3 (POST detectado)<br>";

    // Capturar datos
    $nombre     = $_POST['txtNombre'] ?? null;
    $email      = $_POST['txtEmail'] ?? null;
    $telefono   = $_POST['txtTelefono'] ?? null;
    $direccion  = $_POST['txtDireccion'] ?? null;
    $ciudad     = $_POST['txtCiudad'] ?? null;
    $pais       = $_POST['txtPais'] ?? null;
    $contra     = $_POST['txtContra'] ?? null;
    $contra2    = $_POST['txtContra2'] ?? null;

    echo "DEBUG 4 (Datos capturados)<br>";
    echo "Nombre: $nombre, Email: $email<br>";

    if ($contra !== $contra2) {
        echo "<script>alert('Las contraseñas no coinciden');</script>";
        echo "DEBUG ERROR: Password mismatch<br>";
    } else {

        echo "DEBUG 5 (Passwords OK, verificando email único)<br>";

        // Validar email único
        $sqlVal = "SELECT * FROM customers WHERE Email='$email' AND Activo=1";
        echo "DEBUG SQL VALIDA: $sqlVal<br>";

        $resVal = mysqli_query($conex, $sqlVal);

        if (!$resVal) {
            die("ERROR SQL VALIDACIÓN: " . mysqli_error($conex));
        }

        echo "DEBUG 6 (Query de validación ejecutada)<br>";

        if (mysqli_num_rows($resVal) > 0) {
            echo "DEBUG 7 (Correo ya registrado)<br>";
            echo "<script>alert('Ese correo ya está registrado.');</script>";
        } else {

            echo "DEBUG 8 (Generando ID nuevo)<br>";

            // Generar ID
            $sqlID = "SELECT LPAD((COUNT(*)+1), 4, '0') AS nuevo FROM customers";
            echo "DEBUG SQL ID: $sqlID<br>";

            $resID = mysqli_query($conex, $sqlID);

            if (!$resID) {
                die("ERROR SQL ID: " . mysqli_error($conex));
            }

            $rowID = mysqli_fetch_assoc($resID);
            $nuevoID = "C" . $rowID['nuevo'];

            echo "DEBUG 9 (Nuevo ID generado: $nuevoID)<br>";

            // Insertar cliente
            $sqlIns = "
                INSERT INTO customers 
                    (CustomerID, CompanyName, ContactName, ContactTitle,
                    Address, City, Country, Phone, Email, Password, Activo)
                VALUES 
                    ('$nuevoID', '$nombre', '$nombre', 'Cliente',
                     '$direccion', '$ciudad', '$pais', '$telefono', '$email',
                     SHA2('$contra',256), 1)
            ";

            echo "DEBUG SQL INSERT: $sqlIns<br>";
            echo "DEBUG 10 (Ejecutando INSERT)<br>";

            $ok = mysqli_query($conex, $sqlIns);

            if (!$ok) {
                die("ERROR SQL INSERT: " . mysqli_error($conex));
            }

            echo "DEBUG 11 (Insert completado)<br>";

            echo "<script>alert('Registro exitoso.');</script>";
            echo "<script>location.href='login_cliente.php';</script>";
            exit;
        }
    }
}
?>

<!doctype html>
<html lang="es">
<head>
    <?php include_once('sections/head.inc'); ?>
    <title>Registro de Cliente</title>
</head>
<body class="container-fluid">

<header class="row">
    <?php include_once('sections/header.inc'); ?>
</header>

<main class="row contenido">
    <div class="login">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Crear Cuenta de Cliente</h4>
            </div>
            <div class="card-body">

                <form action="<?php echo $Accion_Formulario; ?>" method="post">
                    <table class="table">

                        <tr>
                            <td align="right"><strong>Nombre Completo:</strong></td>
                            <td><input type="text" name="txtNombre" required></td>
                        </tr>

                        <tr>
                            <td align="right"><strong>Email:</strong></td>
                            <td><input type="email" name="txtEmail" required></td>
                        </tr>

                        <tr>
                            <td align="right"><strong>Teléfono:</strong></td>
                            <td><input type="text" name="txtTelefono"></td>
                        </tr>

                        <tr>
                            <td align="right"><strong>Dirección:</strong></td>
                            <td><input type="text" name="txtDireccion"></td>
                        </tr>

                        <tr>
                            <td align="right"><strong>Ciudad:</strong></td>
                            <td><input type="text" name="txtCiudad"></td>
                        </tr>

                        <tr>
                            <td align="right"><strong>País:</strong></td>
                            <td><input type="text" name="txtPais"></td>
                        </tr>

                        <tr>
                            <td align="right"><strong>Contraseña:</strong></td>
                            <td><input type="password" name="txtContra" required></td>
                        </tr>

                        <tr>
                            <td align="right"><strong>Confirmar Contraseña:</strong></td>
                            <td><input type="password" name="txtContra2" required></td>
                        </tr>

                        <tr>
                            <td colspan="2" align="center">
                                <input type="submit" value="Registrar" class="btn btn-primary">
                                <a href="login_cliente.php" class="btn btn-secondary">Cancelar</a>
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
