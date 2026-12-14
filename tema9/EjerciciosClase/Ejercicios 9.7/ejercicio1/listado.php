<?php 
require_once __DIR__ . '/Empleado.php';
session_start();

if (!isset($_SESSION['empleados'])) {
    $_SESSION['empleados'] = [];
}

// Botón Añadir 100€
if (isset($_POST['subir']) && isset($_POST['indice'])) {
    $i = (int)$_POST['indice'];
    if (isset($_SESSION['empleados'][$i])) {
        $emp = $_SESSION['empleados'][$i];
        $emp->asigna($emp->getNombre(), $emp->getSueldo() + 100);
    }
}

// Botón Eliminar
if (isset($_POST['eliminar']) && isset($_POST['indice'])) {
    $i = (int)$_POST['indice'];
    if (isset($_SESSION['empleados'][$i])) {
        unset($_SESSION['empleados'][$i]);
        $_SESSION['empleados'] = array_values($_SESSION['empleados']);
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
        table {
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 5px;
        }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Sueldo</th>
                <th>Impuestos</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($_SESSION['empleados'] as $i => $empleado): ?>
            <tr>
                <td><?= $empleado->getNombre() ?></td>
                <td><?= $empleado->getSueldo() ?></td>
                <td><?php $empleado->imprimirNombre(); ?></td>
                <td>
                    <form action="" method="post">
                        <input type="hidden" name="indice" value="<?= $i ?>">
                        <input type="submit" name="subir" value="Añadir 100€">
                        <input type="submit" name="eliminar" value="Eliminar">
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <br>
    <a href="index.php"><button type="button">Volver</button></a>
</body>
</html>