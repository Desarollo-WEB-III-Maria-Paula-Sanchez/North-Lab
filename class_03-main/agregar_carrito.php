<?php
session_start();
require_once("codes/conexion.inc");

$id = $_GET['id'];

$sql = "SELECT ProductName, UnitPrice FROM products WHERE ProductID=$id";
$res = mysqli_query($conex, $sql);
$prod = mysqli_fetch_assoc($res);

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

if (isset($_SESSION['carrito'][$id])) {
    $_SESSION['carrito'][$id]['cantidad']++;
} else {
    $_SESSION['carrito'][$id] = [
        'nombre' => $prod['ProductName'],
        'precio' => $prod['UnitPrice'],
        'cantidad' => 1
    ];
}

header("Location: carrito.php");
