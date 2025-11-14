<?php
session_start();
require_once("codes/conexion.inc");

// SOLO CLIENTES
if (!isset($_SESSION["cliente"])) {
    header("Location: login_cliente.php");
    exit;
}

$cliente = $_SESSION["cliente"];

$sql = "SELECT * FROM orders WHERE CustomerID='$cliente' ORDER BY OrderID DESC";
$res = mysqli_query($conex, $sql);
?>
<!doctype html>
<html lang="es">
<head>
    <?php include_once('sections/head.inc'); ?>
    <title>Mis Órdenes</title>
</head>

<body class="container-fluid">

<header class="row">
    <?php include_once('sections/header.inc'); ?>
</header>

<main class="row contenido">

<div class="card tarjeta">
    <div class="card-header">
        <h4 class="card-title">Mis Órdenes</h4>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Orden</th>
                    <th>Fecha</th>
                    <th>Ver</th>
                </tr>
            </thead>

            <tbody>
            <?php while ($row = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><?php echo $row['OrderID']; ?></td>
                    <td><?php echo $row['OrderDate']; ?></td>
                    <td>
                        <a href="ver_orden.php?id=<?php echo $row['OrderID']; ?>" 
                           class="btn btn-primary btn-sm">
                           Ver Detalle
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>

        </table>

    </div>
</div>

</main>

<footer class="row pie">
    <?php include_once('sections/foot.inc'); ?>
</footer>

</body>
</html>
