<?php
require_once('codes/conexion.inc');
session_start();

// Solo administradores pueden entrar
if (!isset($_SESSION["autenticado"]) || $_SESSION["autenticado"] != "SI") {
    header("Location: login.php");
    exit();
}

/* ==========================================================
   DESACTIVAR CLIENTE (ANTES DE GENERAR CUALQUIER SALIDA)
   ========================================================== */
if (isset($_GET['del'])) {

    $id = $_GET['del'];

    $sqlDel = "UPDATE customers SET Activo = 0 WHERE CustomerID = '$id'";
    mysqli_query($conex, $sqlDel) or die("ERROR SQL: ".mysqli_error($conex));

    header("Location: clientes.php");
    exit();
}

/* ==========================================================
   CONSULTA PRINCIPAL
   ========================================================== */
$auxSql = "SELECT CustomerID, ContactName, Email, Phone, City, Country, Activo 
           FROM customers 
           ORDER BY ContactName";

$regis = mysqli_query($conex, $auxSql) or die("ERROR SQL: ".mysqli_error($conex));
?>
<!doctype html>
<html lang="es">
<head>
    <?php include_once('sections/head.inc'); ?>
    <title>Administración de Clientes</title>
</head>
<body class="container-fluid">

<header class="row">
    <?php include_once('sections/header.inc'); ?>
</header>

<main class="row contenido">
    <div class="card tarjeta">

        <div class="card-header">
            <h4 class="card-title">Clientes Registrados</h4>
        </div>

        <div class="card-body">

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Ciudad</th>
                        <th>País</th>
                        <th>Estado</th>
                        <th colspan="2">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($row = mysqli_fetch_assoc($regis)) { ?>
                    <tr>
                        <td><?php echo $row['CustomerID']; ?></td>
                        <td><?php echo $row['ContactName']; ?></td>
                        <td><?php echo $row['Email']; ?></td>
                        <td><?php echo $row['Phone']; ?></td>
                        <td><?php echo $row['City']; ?></td>
                        <td><?php echo $row['Country']; ?></td>

                        <td>
                            <?php 
                                if ($row['Activo'] == 1) {
                                    echo "<span class='text-success'>Activo</span>";
                                } else {
                                    echo "<span class='text-danger'>Inactivo</span>";
                                }
                            ?>
                        </td>

                        <td><a href="mod_cliente.php?id=<?php echo $row['CustomerID']; ?>">Editar</a></td>

                        <td>
                            <?php if ($row['Activo'] == 1) { ?>
                                <a href="clientes.php?del=<?php echo $row['CustomerID']; ?>"
                                   onclick="return confirm('¿Seguro que desea desactivar este cliente?');">
                                   Desactivar
                                </a>
                            <?php } else { echo "---"; } ?>
                        </td>
                    </tr>
                <?php } ?>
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

<?php mysqli_free_result($regis); ?>

