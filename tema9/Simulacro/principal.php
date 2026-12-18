<?php 
require_once __DIR__ . "/Nota.php";
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

if (isset($_SESSION['ultima']) && isset($_SESSION['fecha'])) {
    Nota::setUltima($_SESSION['ultima']);
    Nota::setFecha($_SESSION['fecha']);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>