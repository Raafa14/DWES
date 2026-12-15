<?php 
require_once __DIR__ . "/Menu.php";
session_start();
$mensaje = '';

if (!isset($_SESSION['menus'])) {
    $_SESSION['menus'] = [];
}

// Logica para crear el menu
if (isset($_POST['enviar'])) {
    $existe = false;
    $nombre = trim($_POST['nombre']);
    if (mb_strtolower($_SESSION['menus']) === mb_strtolower($nombre)) {
        $existe = true;
    }
    if (!$existe) {
        $nombreMenu = new Menu($nombre);
        $_SESSION['menus'][] = $nombreMenu;
    } else {
        $mensaje = "<h3 class='error'> El menú ya existe </h3>";
    }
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

    <form action="" method="post">
        Introduce el nombre del menú: <br>
        <input type="text" name="nombre"> <br>
        <input type="submit" name="enviar" value="Crear menú">
    </form> <br>

</body>
</html>