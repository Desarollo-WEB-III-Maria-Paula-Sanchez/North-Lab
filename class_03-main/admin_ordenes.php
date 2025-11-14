<?php
require_once('codes/conexion.inc');
session_start();

// SOLO ADMIN
if (!isset($_SESSION["autenticado"]) || $_SESSION["autenticado"] != "SI") {
    header("Location: login.php");
    exit();
}

$sql = "
    SELECT 
        o.OrderID,
        o.OrderDate,
        o.ShipName,
        c.ContactName,
        c.Address,
        c.City,
        c.Country
    FROM orders o
    INNER JOIN customers c ON o.CustomerID = c.CustomerID
    ORDER BY o.OrderID DESC
";

$res = mysqli_query($conex, $sql) or die(mysqli_error($conex));
?>
<!doctype html>
<html lang="es">
<head>
    <?php include_once('sections/head.inc'); ?>
    <title>Listado de Órdenes</title>
</head>

<body class="container-fluid">

<header class="row">
    <?php include_once('sections/header.inc'); ?>
</header>

<main class="row contenido">
    <div class="card tarjeta">

        <div class="card-header">
            <h4 class="card-title">Órdenes Realizadas</h4>
        </div>

        <div class="card-body">

            <?php if (mysqli_num_rows($res) > 0) { ?>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID Orden</th>
                        <th>Cliente</th>
                        <th>Ciudad</th>
                        <th>País</th>
                        <th>Fecha</th>
                        <th>Nombre Envío</th>
                        <th>Ver</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                    <tr>
                        <td><?php echo $row['OrderID']; ?></td>
                        <td><?php echo $row['ContactName']; ?></td>
                        <td><?php echo $row['City']; ?></td>
                        <td><?php echo $row['Country']; ?></td>
                        <td><?php echo $row['OrderDate']; ?></td>
                        <td><?php echo $row['ShipName']; ?></td>
                        <td>
                            <a href="admin_ver_orden.php?id=<?php echo $row['OrderID']; ?>">
                                Ver Detalle
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>

            <?php } else { echo "<h4>No hay órdenes registradas.</h4>"; } ?>

        </div>
    </div>
</main>

<footer class="row pie">
    <?php include_once('sections/foot.inc'); ?>
</footer>

</body>
</html>

