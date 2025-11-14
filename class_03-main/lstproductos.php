<?php
require_once('codes/conexion.inc');
session_start();

/*
    ACCESO PERMITIDO:
    - ADMIN: $_SESSION["autenticado"] == "SI"
    - CLIENTE: $_SESSION["cliente"] existe
*/

$isAdmin   = isset($_SESSION["autenticado"]) && $_SESSION["autenticado"] == "SI";
$isCliente = isset($_SESSION["cliente"]);

if (!$isAdmin && !$isCliente) {
    header("Location: login.php");
    exit();
}

// Validar categoría
if (!isset($_GET['cod'])) {
    echo "<h3>Error: Categoría no especificada.</h3>";
    exit();
}

$CategoryID = intval($_GET['cod']);

// Consulta de productos
$AuxSql = "
    SELECT 
        p.ProductID, 
        p.ProductName, 
        p.QuantityPerUnit, 
        p.UnitPrice, 
        s.CompanyName 
    FROM products p 
    JOIN suppliers s ON p.SupplierID = s.SupplierID 
    WHERE p.CategoryID = $CategoryID
";

$Regis = mysqli_query($conex, $AuxSql) or die(mysqli_error($conex));
$NunFilas = mysqli_num_rows($Regis);
?>
<!doctype html>
<html lang="en">

<head>
    <?php include_once('sections/head.inc'); ?>
    <meta http-equiv="refresh" content="180;url=codes/salir.php">
    <title>Productos por Categoría</title>

    <?php if ($isAdmin): ?>
        <script>
            function insprod() {
                location.href = "insproducto.php?cat=<?php echo $CategoryID; ?>";
            }
        </script>
    <?php endif; ?>
</head>

<body class="container-fluid">

<header class="row">
    <?php include_once('sections/header.inc'); ?>
</header>

<main class="row contenido">

    <div class="card tarjeta">
        <div class="card-header">
            <h4 class="card-title">Lista de Productos por Categoría</h4>
        </div>

        <div class="card-body">

            <!-- Imagen de categoría -->
            <img src="codes/imagen.php?cod=<?php echo $CategoryID; ?>"
                 width="25%"
                 style="margin-bottom:20px; border:1px solid #ccc; padding:5px;"><br><br>

            <?php
            if ($NunFilas > 0) {

                echo '<table class="table table-striped">';
                echo "<thead><tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Proveedor</th>
                        <th>Precio</th>
                        <th>Cantidad</th>";

                // Acciones ADMIN
                if ($isAdmin) {
                    echo "<th colspan='2' class='text-center'>Acciones</th>";
                }

                // Acciones CLIENTE (solo 1 columna)
                if ($isCliente) {
                    echo "<th class='text-center'>Comprar</th>";
                }

                echo "</tr></thead><tbody>";

                while ($Tupla = mysqli_fetch_assoc($Regis)) {

                    echo "<tr>";
                    echo "<td>" . $Tupla['ProductID'] . "</td>";
                    echo "<td>" . $Tupla['ProductName'] . "</td>";
                    echo "<td>" . $Tupla['CompanyName'] . "</td>";
                    echo "<td>$" . $Tupla['UnitPrice'] . "</td>";
                    echo "<td>" . $Tupla['QuantityPerUnit'] . "</td>";

                    /* ======================
                        ADMIN EDIT/BORRAR
                       ====================== */
                    if ($isAdmin) {
                        echo "<td class='text-center'>
                                <a href='modproducto.php?id=" . $Tupla['ProductID'] . "' class='btn btn-sm btn-warning'>
                                    Editar
                                </a>
                              </td>";

                        echo "<td class='text-center'>
                                <a href='codes/borproducto.php?id=" . $Tupla['ProductID'] . "'
                                   onclick=\"return confirm('¿Seguro que desea eliminar este producto?');\"
                                   class='btn btn-sm btn-danger'>
                                    Borrar
                                </a>
                              </td>";
                    }

                    /* ======================
                        CLIENTE: AGREGAR AL CARRITO
                       ====================== */
                    if ($isCliente) {
                        echo "<td class='text-center'>
                                <a href='agregar_carrito.php?id=" . $Tupla['ProductID'] . "' 
                                   class='btn btn-sm btn-success'>
                                   Agregar al Carrito
                                </a>
                              </td>";
                    }

                    echo "</tr>";
                }

                echo "</tbody></table>";
            } else {
                echo "<h3>No hay productos disponibles</h3>";
            }
            ?>

            <!-- Botón Agregar solo para ADMIN -->
            <?php if ($isAdmin): ?>
                <button type="button" class="btn btn-sm btn-primary" onClick="insprod()">
                    Agregar Producto
                </button>
            <?php endif; ?>

        </div>
    </div>

</main>

<footer class="row pie">
    <?php include_once('sections/foot.inc'); ?>
</footer>

</body>
</html>

<?php
if (isset($Regis)) {
    mysqli_free_result($Regis);
}
?>

