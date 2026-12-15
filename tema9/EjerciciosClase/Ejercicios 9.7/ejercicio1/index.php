<?php 
require_once __DIR__ . '/Empleado.php';
session_start();
$mensaje = '';
if (!isset($_SESSION['empleados'])) {
    $_SESSION['empleados'] = [];
}
if (isset($_POST['enviar'])) {
    $nombre = $_POST['empleado'];
    $sueldo = (float)$_POST['sueldo'];
    $existe = false;
    foreach($_SESSION['empleados'] as $empleado) {
        if (mb_strtolower($nombre) === mb_strtolower($empleado->getNombre())) {
            $existe = true;
        }
    }
    if (!$existe) {
        $nuevoEmpleado = new Empleado($nombre, $sueldo);
        $_SESSION['empleados'][] = $nuevoEmpleado;
    }  else {
        $mensaje = "<h3 class='error'>Ya existe ese nombre</h3>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        h3 {
            color: red;
        }
    </style>
</head>
<body>
    <h1>Introducir empleados</h1>
    <form action="" method="post">

        Nombre del empleado: <br>
        <input type="text" name="empleado" required><br>
        Sueldo: <br>
        <input type="number" name="sueldo" required> <br>
        <input type="submit" name="enviar" value="Enviar"> <br>
    </form>
    <?php echo $mensaje; ?>
    <form action="listado.php" method="post">
        <input type="submit" value="Ir a listado">
    </form>
</body>
</html>