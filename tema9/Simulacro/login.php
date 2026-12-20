<?php
session_start();
$error = '';

// Si el usuario ya tiene sesión iniciada, no le deja volver al login y lo manda dentro
if (isset($_SESSION['usuario'])) {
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

                // Comparación estricta (===) tanto de usuario como de contraseña
                if ($usuario === $nombre && $contra === $contrasena) {
                    $credencialesCorrectas = true;
                    break; // En cuanto acierta, no hace falta seguir leyendo el fichero
                }
            }
            fclose($archivo);

            if (!$credencialesCorrectas) {
                $error = '<h3 class="error">La contraseña o usuario no son correctos!</h3>';
            } else {
                // Gestión de cookie "Recordar contraseña" (antes de cualquier salida HTML)
                if (isset($_POST['check'])) {
                    // Crea la cookie por 30 días (segundos = días * horas * min * seg)
                    setcookie('user', $usuario . "|" . $contra, time() + (30 * 24 * 60 * 60));
                } else {
                    // Borra la cookie poniendo una fecha en el pasado (-3600 segundos)
                    setcookie('user', '', time() - 3600);
                }

                // Guarda el usuario en sesión y redirige a la zona privada
                $_SESSION['usuario'] = $usuario;
                header('Location: principal.php');
                exit;
            }
        }
    } else {
        $error = '<h3 class="error">No se ha encontrado ningun archivo!</h3>';
    }
}

// Recupera los valores de la cookie para rellenar los inputs del formulario
$usuarioCookie = '';
$passCookie = '';

if (isset($_COOKIE['user'])) {
    $userPass = explode("|", $_COOKIE['user']);
    $usuarioCookie = $userPass[0];
    $passCookie = $userPass[1];
}
?>