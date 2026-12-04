<?php 
session_start();
$fechaHoy = "#" . date("d-m-Y") . "#";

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

if (isset($_POST['grabar'])) {
    if (file_exists("mascotas.txt")) {
        $textoArchivo = file_get_contents("mascotas.txt");
        $contenido = fopen("mascotas.txt", "a");
        if (!str_contains($textoArchivo, $fechaHoy)) {
            fwrite($contenido,"\n" . $fechaHoy . PHP_EOL);
            foreach($_SESSION['mascotas'] as $nombre => $datos) {
                fwrite($contenido, $nombre . "-");
                fwrite($contenido, $datos['tipo'] . "-");
                fwrite($contenido, $datos['edad'] . PHP_EOL);
            };
            fclose($contenido);
        } else {
            foreach($_SESSION['mascotas'] as $nombre => $datos) {
                fwrite($contenido, $nombre . "-");
                fwrite($contenido, $datos['tipo'] . "-");
                fwrite($contenido, $datos['edad'] . PHP_EOL);
            };
            fclose($contenido);
        }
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
        td,th{
            border: 3px solid black;
            padding: 5px;
        }
    </style>
</head>
<body>
    <?php 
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
    <hr>
    <?php if (!empty($_SESSION['mascotas'])): ?>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Edad</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($_SESSION['mascotas'] as $nombre => $datos): ?>
            <tr>
                <td><?= $nombre ?></td>
                <td><?= $datos['tipo'] ?></td>
                <td><?= $datos['edad'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <hr>
    <form action="" method="post">
        <input type="submit" name="grabar" value="Grabar en fichero">
    </form>
    <?php endif; ?>
</body>
</html>