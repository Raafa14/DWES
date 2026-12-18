<?php
session_start();
$error = '';
if (isset($_SESSION['usuarios'])) {
    header('Location: principal.php');
    exit;
}


if (isset($_POST['enviar'])) {
    $usuario = trim($_POST['usuario']);
    $contra = trim($_POST['contraseña']);
    if (file_exists('usuarios.dat')) {
        $archivo = fopen('usuarios.dat', 'r');
        $credencialesCorrectas = false;
        if ($archivo) {
            while (($linea = fgets($archivo)) !== false) {
                $linea = trim($linea);
                if ($linea === '') {
                    continue;
                }
                $datos = explode(':', $linea);
                $nombre = $datos[0];
                $contrasena = $datos[1];
                if ($usuario === $nombre && $contra === $contrasena) {
                    $credencialesCorrectas = true;
                    break;
                }
            }
            fclose($archivo);
            if (!$credencialesCorrectas) {
                $error = '<h3 class="error">La contraseña o usuario no son correctos!</h3>';
            } else {
                if (isset($_POST['check'])) {
                    setcookie('user', $usuario . "|" . $contra, time() + (30 * 24 * 60 * 60));
                } else {
                    setcookie('user', '', time() - 3600);
                }
                $_SESSION['usuario'] = $usuario;
                header('Location: principal.php');
                exit;
            }
        }
    } else {
        $error = '<h3 class="error">No se ha encontrado ningun archivo!</h3>';
    }
}

$usuarioCookie = '';
$passCookie = '';

if (isset($_COOKIE['user'])) {
    $userPass = explode("|", $_COOKIE['user']);
    $usuarioCookie = $userPass[0];
    $passCookie = $userPass[1];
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
    </style>
</head>

<body>

    <form action="" method="post">
        <label for="usuario">Introduce el usuario:</label> <br>
        <input type="text" name="usuario" value="<?= htmlspecialchars($usuarioCookie) ?>" id="usuario"><br>
        <label for="contraseña">Introduce la contraseña</label><br>
        <input type="password" name="contraseña" value="<?= htmlspecialchars($passCookie) ?>" id="contraseña"><br><br>

        <label for="check">Recordar contraseña</label>
        <input type="checkbox" name="check" <?php if (isset($_COOKIE['user'])) echo "checked"; ?> id="check"><br>

        <input type="submit" name="enviar" value="Enviar">
    </form>
    <?php
    if (isset($error)) {
        echo $error;
    }
    ?>
    <a href="registro.php">Registrate</a>

</body>

</html>