<?php
require_once('conexion.inc');
session_start();

if ($_SESSION["autenticado"] != "SI") {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    exit("ID no recibido");
}

$ProductID = intval($_GET['id']);

// Obtener CategoryID antes de borrar
$sqlCat = "SELECT CategoryID FROM products WHERE ProductID = $ProductID";
$resCat = mysqli_query($conex, $sqlCat) or die(mysqli_error($conex));
$catData = mysqli_fetch_assoc($resCat);

if (!$catData) {
    exit("Producto no encontrado");
}

$CategoryID = $catData['CategoryID'];

// Borrar el producto
$sqlDel = "DELETE FROM products WHERE ProductID = $ProductID";
mysqli_query($conex, $sqlDel) or die(mysqli_error($conex));

// Volver a la lista
header("Location: ../lstproductos.php?cod=$CategoryID");
exit();
?>
