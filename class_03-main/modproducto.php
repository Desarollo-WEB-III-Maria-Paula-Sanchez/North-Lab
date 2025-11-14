<?php
require_once('codes/conexion.inc');
session_start();

if ($_SESSION["autenticado"] != "SI") {
    header("Location:login.php");
    exit();
}

if (!isset($_GET['id'])) {
    exit("ID NO RECIBIDO");
}

$ProductID = intval($_GET['id']);

// Obtener datos del producto
$sqlProd = "SELECT * FROM products WHERE ProductID = $ProductID";
$resProd = mysqli_query($conex, $sqlProd) or die(mysqli_error($conex));
$prod = mysqli_fetch_assoc($resProd);

if (!$prod) {
    exit("Producto no existe");
}

$CategoryID = $prod['CategoryID'];

// Lista de proveedores
$sqlProv = "SELECT SupplierID, CompanyName FROM suppliers ORDER BY CompanyName";
$resProv = mysqli_query($conex, $sqlProv);

// Si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ProductName     = $_POST['ProductName'];
    $SupplierID      = $_POST['SupplierID'];
    $QuantityPerUnit = $_POST['QuantityPerUnit'];
    $UnitPrice       = $_POST['UnitPrice'];
    $UnitsInStock    = $_POST['UnitsInStock'];
    $UnitsOnOrder    = $_POST['UnitsOnOrder'];
    $ReorderLevel    = $_POST['ReorderLevel'];

    $sqlUpd = "UPDATE products SET
                ProductName = '$ProductName',
                SupplierID = $SupplierID,
                QuantityPerUnit = '$QuantityPerUnit',
                UnitPrice = $UnitPrice,
                UnitsInStock = $UnitsInStock,
                UnitsOnOrder = $UnitsOnOrder,
                ReorderLevel = $ReorderLevel
               WHERE ProductID = $ProductID";

    mysqli_query($conex, $sqlUpd) or die(mysqli_error($conex));

    header("Location: lstproductos.php?cod=$CategoryID");
    exit();
}
?>
<!doctype html>
<html lang="es">
<head>
    <?php include_once('sections/head.inc'); ?>
    <title>Modificar Producto</title>
</head>
<body class="container-fluid">

<header class="row">
    <?php include_once ('sections/header.inc'); ?>
</header>

<main class="row contenido">
    <div class="card tarjeta">
        <div class="card-header">
            <h4 class="card-title">Modificar Producto #<?php echo $ProductID; ?></h4>
        </div>
        <div class="card-body">

            <form method="POST">
                <table class="table">

                    <tr>
                        <td><strong>Nombre</strong></td>
                        <td><input type="text" name="ProductName" value="<?php echo $prod['ProductName']; ?>" required></td>
                    </tr>

                    <tr>
                        <td><strong>Proveedor</strong></td>
                        <td>
                            <select name="SupplierID" required>
                                <?php
                                while ($p = mysqli_fetch_assoc($resProv)) {
                                    $sel = ($p['SupplierID'] == $prod['SupplierID']) ? "selected" : "";
                                    echo "<option value='".$p['SupplierID']."' $sel>".$p['CompanyName']."</option>";
                                }
                                ?>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <td><strong>Cantidad/Unidad</strong></td>
                        <td><input type="text" name="QuantityPerUnit" value="<?php echo $prod['QuantityPerUnit']; ?>" required></td>
                    </tr>

                    <tr>
                        <td><strong>Precio</strong></td>
                        <td><input type="number" step="0.01" name="UnitPrice" value="<?php echo $prod['UnitPrice']; ?>" required></td>
                    </tr>

                    <tr>
                        <td><strong>Stock</strong></td>
                        <td><input type="number" name="UnitsInStock" value="<?php echo $prod['UnitsInStock']; ?>" required></td>
                    </tr>

                    <tr>
                        <td><strong>Orden</strong></td>
                        <td><input type="number" name="UnitsOnOrder" value="<?php echo $prod['UnitsOnOrder']; ?>" required></td>
                    </tr>

                    <tr>
                        <td><strong>Reorden</strong></td>
                        <td><input type="number" name="ReorderLevel" value="<?php echo $prod['ReorderLevel']; ?>" required></td>
                    </tr>

                    <tr>
                        <td colspan="2" align="center">
                            <input type="submit" value="Guardar Cambios" class="btn btn-primary">
                            <a href="lstproductos.php?cod=<?php echo $CategoryID; ?>" class="btn btn-secondary">Cancelar</a>
                        </td>
                    </tr>

                </table>
            </form>

        </div>
    </div>
</main>

<footer class="row pie">
    <?php include_once ('sections/foot.inc'); ?>
</footer>

</body>
</html>
