<?php
require_once('conexion.inc');

// Start session environment
session_start();

/*
   PERMITIR VER LA IMAGEN:
   - ADMIN: $_SESSION["autenticado"] == "SI"
   - CLIENTE: $_SESSION["cliente"] existe
*/

if (
    !(
        (isset($_SESSION["autenticado"]) && $_SESSION["autenticado"] == "SI") ||
        (isset($_SESSION["cliente"]))
    )
) {
    // Usuario sin permisos
    exit("Sin permiso para ver esta imagen.");
}

// Validar parámetro
if (!isset($_GET['cod'])) {
    exit("Código inválido.");
}

// Obtener imagen desde BD
$AuxSql = sprintf(
    "SELECT Imagen, Mime FROM categories WHERE CategoryID = %s",
    intval($_GET['cod'])
);

$Regis = mysqli_query($conex, $AuxSql) or die(mysqli_error($conex));
$tupla = mysqli_fetch_assoc($Regis);

// Si existe imagen en la BD
if ($tupla && !empty($tupla['Imagen'])) {
    header("Content-Type: " . $tupla['Mime']);
    echo $tupla['Imagen'];
} else {

    // Si NO hay imagen → mostrar imagen por defecto
    header("Content-Type: image/png");
    readfile("../images/noimage.png");
}
?>

