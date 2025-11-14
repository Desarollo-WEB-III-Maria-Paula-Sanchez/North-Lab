<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once('codes/conexion.inc');
session_start();

// SOLO ADMIN
if (!isset($_SESSION["autenticado"]) || $_SESSION["autenticado"] != "SI") {
    header("Location: login.php");
    exit();
}

// ----------------------------
// OBTENER ID SEGÚN EL MÉTODO
// ----------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_POST['id']) || $_POST['id'] == "") {
        die("ERROR: Falta ID (POST)");
    }

    $id = mysqli_real_escape_string($conex, $_POST['id']);

} else {

    if (!isset($_GET['id']) || $_GET['id'] == "") {
        die("ERROR: Falta ID (GET)");
    }

    $id = mysqli_real_escape_string($conex, $_GET['id']);
}

// ----------------------------
// CONSULTAR CLIENTE
// ----------------------------
$sql = "SELECT * FROM customers WHERE CustomerID='$id'";
$res = mysqli_query($conex, $sql) or die("ERROR SELECT: " . mysqli_error($conex));

if (mysqli_num_rows($res) == 0) {
    die("ERROR: Cliente no encontrado.");
}

$cli = mysqli_fetch_assoc($res);

// ----------------------------
// GUARDAR CAMBIOS (POST)
// ----------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre    = mysqli_real_escape_string($conex, $_POST['txtNombre']);
    $email     = mysqli_real_escape_string($conex, $_POST['txtEmail']);
    $telefono  = mysqli_real_escape_string($conex, $_POST['txtTelefono']);
    $direccion = mysqli_real_escape_string($conex, $_POST['txtDireccion']);
    $ciudad    = mysqli_real_escape_string($conex, $_POST['txtCiudad']);
    $pais      = mysqli_real_escape_string($conex, $_POST['txtPais']);

    $sqlUpdate = "
        UPDATE customers SET
            CompanyName  = '$nombre',
            ContactName  = '$nombre',
            Address      = '$direccion',
            City         = '$ciudad',
            Country      = '$pais',
            Phone        = '$telefono',
            Email        = '$email'
        WHERE CustomerID = '$id'
    ";

    if (!mysqli_query($conex, $sqlUpdate)) {
        die("ERROR UPDATE: " . mysqli_error($conex));
    }

    echo "<script>alert('Cliente actualizado con éxito');</script>";
    echo "<script>location.href='clientes.php';</script>";
    exit;
}

?>
<!doctype html>
<html lang="es">

<head>
    <?php include_once('sections/head.inc'); ?>
    <title>Editar Cliente</title>
</head>

<body class="container-fluid">

<header class="row">
    <?php include_once('sections/header.inc'); ?>
</header>

<main class="row contenido">

    <div class="card tarjeta">
        <div class="card-header">
            <h4 class="card-title">Editar Cliente</h4>
        </div>

        <div class="card-body">

            <!-- DEBUG opcional -->
            <!-- <?php echo "<b>DEBUG ID:</b> $id"; ?> -->

            <form method="post" action="mod_cliente.php">
                <input type="hidden" name="id" value="<?php echo $id; ?>">

                <table class="table table-bordered">

                    <tr>
                        <td><strong>Nombre</strong></td>
                        <td><input type="text" name="txtNombre" value="<?php echo $cli['CustomerName']; ?>" required></td>
                    </tr>

                    <tr>
                        <td><strong>Email</strong></td>
                        <td><input type="email" name="txtEmail" value="<?php echo $cli['Email']; ?>" required></td>
                    </tr>

                    <tr>
                        <td><strong>Teléfono</strong></td>
                        <td><input type="text" name="txtTelefono" value="<?php echo $cli['Phone']; ?>"></td>
                    </tr>

                    <tr>
                        <td><strong>Dirección</strong></td>
                        <td><input type="text" name="txtDireccion" value="<?php echo $cli['Address']; ?>"></td>
                    </tr>

                    <tr>
                        <td><strong>Ciudad</strong></td>
                        <td><input type="text" name="txtCiudad" value="<?php echo $cli['City']; ?>"></td>
                    </tr>

                    <tr>
                        <td><strong>País</strong></td>
                        <td><input type="text" name="txtPais" value="<?php echo $cli['Country']; ?>"></td>
                    </tr>

                    <tr>
                        <td colspan="2" align="center">
                            <input type="submit" class="btn btn-primary" value="Guardar">
                            <a href="clientes.php" class="btn btn-secondary">Cancelar</a>
                        </td>
                    </tr>

                </table>
            </form>

        </div>
    </div>

</main>

<footer class="row pie">
    <?php include_once('sections/foot.inc'); ?>
</footer>

</body>
</html>

