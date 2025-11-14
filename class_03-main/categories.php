<?php
require_once('codes/conexion.inc');
session_start();

/*
    ACCESO PERMITIDO:
    - ADMIN: $_SESSION["autenticado"] == "SI"
    - CLIENTE: $_SESSION["cliente"] existe
*/

if (
    !(
        (isset($_SESSION["autenticado"]) && $_SESSION["autenticado"] == "SI") ||
        (isset($_SESSION["cliente"]))
    )
) {
    header("Location: login.php");
    exit();
}

$isAdmin = (isset($_SESSION["autenticado"]) && $_SESSION["autenticado"] == "SI");

$auxSql = "SELECT * FROM categories";
$regis = mysqli_query($conex, $auxSql) or die(mysqli_error($conex));
$nunFilas = mysqli_num_rows($regis);
?>
<!doctype html>
<html lang="en">
<head>
    <?php include_once ('sections/head.inc'); ?>
    <meta http-equiv="refresh" content="180;url=codes/salir.php">
    <title>List of Categories</title>

    <script>
        function inscateg() {
            location.href = "inscateg.php";
        }
    </script>

</head>
<body class="container-fluid">
<header class="row">
    <?php include_once ('sections/header.inc'); ?>
</header>

<main class="row contenido">
    <div class="card tarjeta">
        <div class="card-header">
            <h4 class="card-title">Categorías de Productos</h4>
        </div>

        <div class="card-body">
            <?php
            if ($nunFilas > 0) {
                echo '<table class="table table-striped">';
                echo "<thead>";
                echo "<tr>";
                echo "<td><strong>Código</strong></td>";
                echo "<td><strong>Nombre</strong></td>";
                echo "<td><strong>Descripción</strong></td>";

                // SOLO ADMIN PUEDE MODIFICAR
                if ($isAdmin) {
                    echo "<td colspan='2' align='center'><strong>Modificar</strong></td>";
                }

                echo "</tr>";
                echo "</thead><tbody>";

                while ($Tupla = mysqli_fetch_assoc($regis)) {

                    echo "<tr>";

                    // Código con link a productos
                    echo "<td><a href='lstproductos.php?cod=" . $Tupla['CategoryID'] . "'>"
                        . $Tupla['CategoryID'] . "</a></td>";

                    echo "<td>" . $Tupla['CategoryName'] . "</td>";
                    echo "<td>" . $Tupla['Description'] . "</td>";

                    // BOTONES SOLO PARA ADMIN
                    if ($isAdmin) {
                        echo "<td align='center'><a href='modcateg.php?cod=" . $Tupla['CategoryID'] . "'>Editar</a></td>";
                        echo "<td align='center'><a href='codes/borcateg.php?cod=" . $Tupla['CategoryID'] . "' onclick=\"return confirm('¿Borrar categoría?');\">Borrar</a></td>";
                    }

                    echo "</tr>";
                }

                echo "</tbody></table>";
            } else {
                echo "<h3>No hay datos disponibles</h3>";
            }
            ?>

            <!-- BOTÓN AGREGAR SOLO PARA ADMIN -->
            <?php if ($isAdmin) { ?>
                <button type="button" class="btn btn-sm btn-primary" onClick="inscateg()">Agregar Categoría</button>
            <?php } ?>

        </div>
    </div>
</main>

<footer class="row pie">
    <?php include_once ('sections/foot.inc'); ?>
</footer>

</body>
</html>

<?php
if (isset($regis)) {
    mysqli_free_result($regis);
}
?>

