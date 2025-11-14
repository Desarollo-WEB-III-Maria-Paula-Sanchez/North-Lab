<?php
session_start();
require_once("codes/conexion.inc");

// SOLO CLIENTE
if (!isset($_SESSION["cliente"])) {
    header("Location: login_cliente.php");
    exit;
}

$cliente = $_SESSION["cliente"];
$carrito = $_SESSION["carrito"] ?? [];

// Si el carrito está vacío → no hay compra
if (empty($carrito)) {
    header("Location: carrito.php");
    exit;
}

// 1. Obtener datos del cliente
$sqlCli = "SELECT ContactName, Address, City, Region, PostalCode, Country 
           FROM customers WHERE CustomerID = '$cliente'";
$resCli = mysqli_query($conex, $sqlCli);
$cli = mysqli_fetch_assoc($resCli);

$shipRegion = $cli["Region"] ?: null;
$shipPostal = $cli["PostalCode"] ?: null;

// 2. Insertar orden
$sqlOrden = "
    INSERT INTO orders (
        CustomerID, EmployeeID, OrderDate, RequiredDate, ShippedDate,
        ShipVia, Freight, ShipName, ShipAddress, ShipCity, ShipRegion,
        ShipPostalCode, ShipCountry
    ) VALUES (
        '$cliente',
        1,
        NOW(),
        DATE_ADD(NOW(), INTERVAL 7 DAY),
        NOW(),
        1,
        0.00,
        '{$cli['ContactName']}',
        '{$cli['Address']}',
        '{$cli['City']}',
        " . ($shipRegion ? "'$shipRegion'" : "NULL") . ",
        " . ($shipPostal ? "'$shipPostal'" : "NULL") . ",
        '{$cli['Country']}'
    )
";

mysqli_query($conex, $sqlOrden) or die("ERROR INSERT ORDER: " . mysqli_error($conex));
$ordenID = mysqli_insert_id($conex);

// 3. Insertar detalles + descontar inventario
foreach ($carrito as $id => $item) {
    $precio = $item['precio'];
    $cant   = $item['cantidad'];

    $sqlDet = "
        INSERT INTO order_details (OrderID, ProductID, UnitPrice, Quantity, Discount)
        VALUES ($ordenID, $id, $precio, $cant, 0)
    ";
    mysqli_query($conex, $sqlDet);

    $sqlStock = "
        UPDATE products
        SET UnitsInStock = UnitsInStock - $cant
        WHERE ProductID = $id
    ";
    mysqli_query($conex, $sqlStock);
}

// 4. Limpiar carrito
unset($_SESSION["carrito"]);

// 5. Redirigir al historial
header("Location: mis_ordenes.php");
exit;
?>

