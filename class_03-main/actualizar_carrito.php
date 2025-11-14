<?php
session_start();

if (!isset($_SESSION["cliente"])) {
    header("Location: login_cliente.php");
    exit;
}

if (!isset($_POST["id"]) || !isset($_POST["cantidad"])) {
    header("Location: carrito.php");
    exit;
}

$id = $_POST["id"];
$cantidad = intval($_POST["cantidad"]);

if ($cantidad < 1) $cantidad = 1;

if (isset($_SESSION["carrito"][$id])) {
    $_SESSION["carrito"][$id]["cantidad"] = $cantidad;
}

header("Location: carrito.php");
exit;
?>

