<?php 
session_start();
$error = '';

if (isset($_POST['enviar'])) {
    $usuario = trim($_POST['usuario']);
    $contra = trim($_POST['contra']);

    if ($usuario === '' || $contra === '') {
        $error = "<h3 class='error'>La contraseña y/o el usuario NO deben de estar vacios!</h3>";
    } else {
        $existe = false;
        if (file_exists('usuarios.dat')) {
            $archivo = fopen('usuarios.dat', 'r');
            while(($linea = fgets($archivo)) !== false) {
                $linea = trim($linea);
                if ($linea === '') {
                    continue;
                }
                $datos = explode(':', $linea);
                $nombre = $datos[0];
                $pass = $datos[1];
                if ($usuario === $nombre) {
                    $existe = true;
                    $error = "<h3 class='error'>El nombre de usuario ya está registrado!</h3>";
                    break;
                } 
            }
            fclose($archivo);

        }
        if (!$existe) {
            $archivo = fopen('usuarios.dat', 'a');
            fwrite($archivo, "\n" . $usuario . ":" . $contra);
            fclose($archivo);
            header('Location: login.php');
            exit;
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
        .error {
            color: red;
        }
        .registrado {
            color: green;
        }
    </style>
</head>
<body>
    <form action="" method="post">

        <label for="usuario">Usuario: </label><br>
        <input type="text" name="usuario" id="usuario"><br>
        <label for="contra">Contraseña: </label><br>
        <input type="password" name="contra" id="contra"><br><br>

        <input type="submit" name="enviar" value="Enviar">

        <?php echo $error ?>

    </form>
    <a href="login.php">Volver a login</a>
</body>
</html>