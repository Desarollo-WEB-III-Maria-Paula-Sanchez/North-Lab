<?php
session_start();
require_once("codes/conexion.inc");

// SOLO CLIENTES
if (!isset($_SESSION["cliente"])) {
    header("Location: login_cliente.php");
    exit;
}

$cliente = $_SESSION["cliente"];

// Validar parámetro ID
if (!isset($_GET["id"])) {
    die("<h3>ERROR: Falta el ID de la orden</h3>");
}

$ordenID = intval($_GET["id"]);

/* -------------------------------------------
   1. Verificar que la orden pertenece al cliente
----------------------------------------------*/
$sql = "
    SELECT o.*, c.ContactName, c.Address, c.City, c.Country 
    FROM orders o
    JOIN customers c ON o.CustomerID = c.CustomerID
    WHERE o.OrderID = $ordenID 
      AND o.CustomerID = '$cliente'
";

$res = mysqli_query($conex, $sql);

if (mysqli_num_rows($res) == 0) {
    die("<h3>No tienes permiso para ver esta orden.</h3>");
}

$orden = mysqli_fetch_assoc($res);

/* -------------------------------------------
   2. Obtener detalles de la orden
----------------------------------------------*/
$sqlDet = "
    SELECT od.*, p.ProductName
    FROM order_details od
    JOIN products p ON od.ProductID = p.ProductID
    WHERE od.OrderID = $ordenID
";

$resDet = mysqli_query($conex, $sqlDet);
?>
<!doctype html>
<html lang="es">
<head>
    <?php include_once('sections/head.inc'); ?>
    <title>Detalle de Orden <?php echo $ordenID; ?></title>
</head>

<body class="container-fluid">

<header class="row">
    <?php include_once('sections/header.inc'); ?>
</header>

<main class="row contenido">

<div class="card tarjeta">

    <div class="card-header">
        <h4 class="card-title">Detalle de la Orden #<?php echo $ordenID; ?></h4>
    </div>

    <div class="card-body">

        <h5><strong>Cliente:</strong> <?php echo $orden['ContactName']; ?></h5>
        <h5><strong>Dirección:</strong> <?php echo $orden['Address']; ?></h5>
        <h5><strong>Ciudad:</strong> <?php echo $orden['City']; ?></h5>
        <h5><strong>País:</strong> <?php echo $orden['Country']; ?></h5>
        <h5><strong>Fecha:</strong> <?php echo $orden['OrderDate']; ?></h5>

        <hr>

        <h5>Productos comprados:</h5>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
            <?php 
            $total = 0;
            while ($det = mysqli_fetch_assoc($resDet)): 
                $subtotal = $det['UnitPrice'] * $det['Quantity'];
                $total += $subtotal;
            ?>
                <tr>
                    <td><?php echo $det['ProductName']; ?></td>
                    <td>$<?php echo number_format($det['UnitPrice'],2); ?></td>
                    <td><?php echo $det['Quantity']; ?></td>
                    <td>$<?php echo number_format($subtotal,2); ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

        <h3 class="text-end">
            <strong>Total:</strong> $<?php echo number_format($total, 2); ?>
        </h3>

        <a href="mis_ordenes.php" class="btn btn-secondary">Volver</a>

    </div>
</div>

</main>

<footer class="row pie">
    <?php include_once('sections/foot.inc'); ?>
</footer>

</body>
</html>

