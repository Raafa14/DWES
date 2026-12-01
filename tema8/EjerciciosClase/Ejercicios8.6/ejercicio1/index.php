<?php 
session_start();

if (!isset($_SESSION['mascotas'])) {
    $_SESSION['mascotas'] = [];
} 
if (isset($_POST['enviar'])) {
        $nombre = trim($_POST['nombre']);
        $tipo = trim($_POST['tipo']);
        $edad = $_POST['edad'];
    $_SESSION['mascotas'][$nombre] = [
        'tipo' => $tipo,
        'edad' => $edad
    ];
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
    <?php 
    $fechaHoy = "#" . date("d-m-Y") . "#";
    echo "<h1>Fecha de hoy: " . $fechaHoy . "</h1><br>";
    ?>
    <form action="" method="post">
        Introduce el nombre de la mascosta: <br>
        <input type="text" name="nombre" required><br>
        Introduce el tipo animal(perro, gato, hamster): <br>
        <input type="text" name="tipo" required><br>
        Introduce la edad del animal: <br>
        <input type="number" name="edad" required><br>
        <input type="submit" name="enviar" value="Enviar"><br>
    </form>
</body>
</html>