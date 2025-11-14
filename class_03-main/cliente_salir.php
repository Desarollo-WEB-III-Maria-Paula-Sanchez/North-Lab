<?php
session_start();
unset($_SESSION["cliente"]);
unset($_SESSION["cliente_nombre"]);
session_destroy();

header("Location: index.php");
exit;
?>
