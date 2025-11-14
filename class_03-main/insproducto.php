<?php
require_once('codes/conexion.inc');
session_start();

if ($_SESSION["autenticado"] != "SI") {
    header("Location:login.php");
    exit();
}

$CategoryID = $_GET['cat'];

// Obtener proveedores
$sqlProv = "SELECT SupplierID, CompanyName FROM suppliers ORDER BY CompanyName";
$regProv = mysqli_query($conex, $sqlProv);

// Si enviaron el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ProductName      = $_POST['ProductName'];
    $SupplierID       = $_POST['SupplierID'];
    $QuantityPerUnit  = $_POST['QuantityPerUnit'];
    $UnitPrice        = $_POST['UnitPrice'];
    $UnitsInStock     = $_POST['UnitsInStock'];
    $UnitsOnOrder     = $_POST['UnitsOnOrder'];
    $ReorderLevel     = $_POST['ReorderLevel'];

    $sqlIns = "INSERT INTO products 
        (ProductName, SupplierID, CategoryID, QuantityPerUnit, UnitPrice, 
         UnitsInStock, UnitsOnOrder, ReorderLevel, Discontinued)
        VALUES
        ('$ProductName', $SupplierID, $CategoryID, '$QuantityPerUnit', $UnitPrice,
         $UnitsInStock, $UnitsOnOrder, $ReorderLevel, 0)";

    mysqli_query($conex, $sqlIns) or die(mysqli_error($conex));

    // Regresar a la lista de productos
    header("Location: lstproductos.php?cod=$CategoryID");
    exit();
}
?>
<!doctype html>
<html lang="es">
<head>
    <?php include_once('sections/head.inc'); ?>
    <title>Agregar Producto</title>
</head>
<body class="container-fluid">

<header class="row">
    <?php include_once('sections/header.inc'); ?>
</header>

<main class="row contenido">
    <div class="card tarjeta">
        <div class="card-header">
            <h4 class="card-title">Agregar Producto a la Categoría <?php echo $CategoryID; ?></h4>
        </div>
        <div class="card-body">

            <form method="POST">

                <table class="table">

                    <tr>
                        <td><strong>Nombre del Producto</strong></td>
                        <td><input type="text" name="ProductName" required></td>
                    </tr>

                    <tr>
                        <td><strong>Proveedor</strong></td>
                        <td>
                            <select name="SupplierID" required>
                                <option value="">Seleccione...</option>
                                <?php
                                while ($fila = mysqli_fetch_assoc($regProv)) {
                                    echo "<option value='".$fila['SupplierID']."'>".$fila['CompanyName']."</option>";
                                }
                                ?>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <td><strong>Cantidad por Unidad</strong></td>
                        <td><input type="text" name="QuantityPerUnit" required></td>
                    </tr>

                    <tr>
                        <td><strong>Precio Unitario</strong></td>
                        <td><input type="number" step="0.01" name="UnitPrice" required></td>
                    </tr>

                    <tr>
                        <td><strong>Unidades en Stock</strong></td>
                        <td><input type="number" name="UnitsInStock" required></td>
                    </tr>

                    <tr>
                        <td><strong>Unidades en Orden</strong></td>
                        <td><input type="number" name="UnitsOnOrder" required></td>
                    </tr>

                    <tr>
                        <td><strong>Nivel de Reorden</strong></td>
                        <td><input type="number" name="ReorderLevel" required></td>
                    </tr>

                    <tr>
                        <td colspan="2" align="center">
                            <input type="submit" value="Guardar" class="btn btn-primary">
                            <a href="lstproductos.php?cod=<?php echo $CategoryID; ?>" class="btn btn-secondary">Cancelar</a>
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
