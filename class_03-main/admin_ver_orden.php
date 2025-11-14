<?php
require_once('codes/conexion.inc');
session_start();

// SOLO ADMIN
if (!isset($_SESSION["autenticado"]) || $_SESSION["autenticado"] != "SI") {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("ERROR: Falta ID de orden.");
}

$id = intval($_GET['id']);

// ----------------------------
// DATOS GENERALES DE LA ORDEN
// ----------------------------
$sqlOrden = "
    SELECT 
        o.*, 
        c.ContactName,
        c.Address,
        c.City,
        c.Region,
        c.PostalCode,
        c.Country,
        c.Phone
    FROM orders o
    INNER JOIN customers c ON o.CustomerID = c.CustomerID
    WHERE o.OrderID = $id
";

$resOrden = mysqli_query($conex, $sqlOrden) or die(mysqli_error($conex));
$orden = mysqli_fetch_assoc($resOrden);

if (!$orden) {
    die("Orden no encontrada.");
}

// ----------------------------
// DETALLE DE LA ORDEN
// ----------------------------
$sqlDet = "
    SELECT 
        d.ProductID,
        p.ProductName,
        d.UnitPrice,
        d.Quantity,
        d.Discount,
        (d.UnitPrice * d.Quantity * (1 - d.Discount)) AS Subtotal
    FROM order_details d
    INNER JOIN products p ON d.ProductID = p.ProductID
    WHERE d.OrderID = $id
";

$resDet = mysqli_query($conex, $sqlDet) or die(mysqli_error($conex));
?>
<!doctype html>
<html lang="es">

<head>
    <?php include_once('sections/head.inc'); ?>
    <title>Detalle de Orden</title>
</head>

<body class="container-fluid">
<header class="row">
    <?php include_once('sections/header.inc'); ?>
</header>

<main class="row contenido">

    <div class="card tarjeta">
        <div class="card-header">
            <h4 class="card-title">Detalle de Orden #<?php echo $id; ?></h4>
        </div>

        <div class="card-body">

            <h5>Datos del Cliente</h5>
            <p><strong>Nombre:</strong> <?php echo $orden['ContactName']; ?></p>
            <p><strong>Teléfono:</strong> <?php echo $orden['Phone']; ?></p>
            <p><strong>Dirección:</strong> <?php echo $orden['Address']; ?></p>
            <p><strong>Ciudad:</strong> <?php echo $orden['City']; ?></p>
            <p><strong>País:</strong> <?php echo $orden['Country']; ?></p>

            <hr>

            <h5>Datos de Envío</h5>
            <p><strong>Nombre:</strong> <?php echo $orden['ShipName']; ?></p>
            <p><strong>Dirección:</strong> <?php echo $orden['ShipAddress']; ?></p>
            <p><strong>Ciudad:</strong> <?php echo $orden['ShipCity']; ?></p>
            <p><strong>País:</strong> <?php echo $orden['ShipCountry']; ?></p>

            <hr>

            <h5>Productos Comprados</h5>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID Producto</th>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Descuento</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    <?php 
                    $total = 0;
                    while ($d = mysqli_fetch_assoc($resDet)) {
                        $total += $d['Subtotal'];
                    ?>
                    <tr>
                        <td><?php echo $d['ProductID']; ?></td>
                        <td><?php echo $d['ProductName']; ?></td>
                        <td>$<?php echo number_format($d['UnitPrice'], 2); ?></td>
                        <td><?php echo $d['Quantity']; ?></td>
                        <td><?php echo ($d['Discount'] * 100) . "%"; ?></td>
                        <td>$<?php echo number_format($d['Subtotal'], 2); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

            <h4>Total: $<?php echo number_format($total, 2); ?></h4>

            <a href="admin_ordenes.php" class="btn btn-secondary">Volver</a>

        </div>
    </div>

</main>

<footer class="row pie">
    <?php include_once('sections/foot.inc'); ?>
</footer>

</body>
</html>

