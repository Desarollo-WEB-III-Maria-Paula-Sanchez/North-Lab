<?php
session_start();
require_once("codes/conexion.inc");

// SOLO CLIENTES
if (!isset($_SESSION["cliente"])) {
    header("Location: login_cliente.php");
    exit;
}

$carrito = $_SESSION["carrito"] ?? [];
$total = 0;
?>
<!doctype html>
<html lang="es">
<head>
    <?php include_once('sections/head.inc'); ?>
    <title>Mi Carrito</title>
</head>

<body class="container-fluid">

<header class="row">
    <?php include_once('sections/header.inc'); ?>
</header>

<main class="row contenido">

<div class="card tarjeta">
    <div class="card-header">
        <h4 class="card-title">Carrito de Compras</h4>
    </div>

    <div class="card-body">

        <?php if (empty($carrito)): ?>
            <h4>Tu carrito está vacío</h4>
            <a href="categories.php" class="btn btn-primary">Seguir comprando</a>

        <?php else: ?>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($carrito as $id => $item): 

                    // CONSULTAR STOCK REAL
                    $sqlStock = "SELECT UnitsInStock FROM products WHERE ProductID = $id";
                    $resStock = mysqli_query($conex, $sqlStock);
                    $rowStock = mysqli_fetch_assoc($resStock);
                    $maxStock = $rowStock["UnitsInStock"];

                    if ($item["cantidad"] > $maxStock) {
                        $_SESSION["carrito"][$id]["cantidad"] = $maxStock;
                        $item["cantidad"] = $maxStock;
                    }

                    $subtotal = $item['precio'] * $item['cantidad'];
                    $total += $subtotal;
                ?>
                    <tr>
                        <td><?php echo $item['nombre']; ?></td>
                        <td>$<?php echo number_format($item['precio'], 2); ?></td>

                        <!-- SELECT CON STOCK -->
                        <td>
                            <form method="post" action="actualizar_carrito.php" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">

                                <select name="cantidad" onchange="this.form.submit()">
                                    <?php 
                                    for ($i = 1; $i <= $maxStock; $i++) {
                                        $sel = ($i == $item["cantidad"]) ? "selected" : "";
                                        echo "<option value='$i' $sel>$i</option>";
                                    }
                                    ?>
                                </select>
                            </form>
                        </td>

                        <td>$<?php echo number_format($subtotal, 2); ?></td>

                        <td>
                            <a href="quitar_carrito.php?id=<?php echo $id; ?>"
                               class="btn btn-danger btn-sm">X</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>

            </table>

            <h3 class="text-end">Total: $<?php echo number_format($total, 2); ?></h3>

            <div class="text-end">
                <a href="crear_orden.php" class="btn btn-success btn-lg">
                    Confirmar compra
                </a>
            </div>

        <?php endif; ?>

    </div>
</div>

</main>

<footer class="row pie">
    <?php include_once('sections/foot.inc'); ?>
</footer>

</body>
</html>

