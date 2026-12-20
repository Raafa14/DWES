<?php 
// Arranca la sesión (aunque aquí no usas $_SESSION, no molesta; en un registro real
// podrías omitirlo si no guardas mensajes flash ni usuario en sesión).
session_start();
$error = '';

// Comprueba si se ha enviado el formulario pulsando el botón con name="enviar"
if (isset($_POST['enviar'])) {
    // trim() elimina espacios en blanco al principio y al final
    $usuario = trim($_POST['usuario']);
    $contra = trim($_POST['contra']);

    // Validación en servidor: usa || (OR) para que falle si falta cualquiera de los dos
    if ($usuario === '' || $contra === '') {
        $error = "<h3 class='error'>La contraseña y/o el usuario NO deben de estar vacios!</h3>";
    } else {
        // Bandera para saber si el usuario ya existe en el fichero
        $existe = false;

        // Comprueba que el archivo exista antes de abrirlo en modo lectura ('r')
        if (file_exists('usuarios.dat')) {
            $archivo = fopen('usuarios.dat', 'r');
            // Lee línea a línea hasta llegar al final del fichero (false)
            while (($linea = fgets($archivo)) !== false) {
                $linea = trim($linea); // Quita saltos de línea \n / \r
                if ($linea === '') {
                    continue; // Salta líneas en blanco sin romper el explode()
                }
                // Divide "usuario:clave" en un array de 2 posiciones
                $datos = explode(':', $linea);
                $nombre = $datos[0];
                $pass = $datos[1];

                // Si ya existe ese nombre, marca bandera, guarda error y sale del bucle
                if ($usuario === $nombre) {
                    $existe = true;
                    $error = "<h3 class='error'>El nombre de usuario ya está registrado!</h3>";
                    break;
                } 
            }
            fclose($archivo); // Siempre cerrar el recurso abierto de fopen()
        }

        // Si tras recorrer el fichero no existía, lo añade al final en modo 'a' (append)
        if (!$existe) {
            $archivo = fopen('usuarios.dat', 'a');
            // "\n" evita que el nuevo usuario se pegue a la última línea si no tenía salto
            fwrite($archivo, "\n" . $usuario . ":" . $contra);
            fclose($archivo);

            // Redirige al login y corta la ejecución con exit;
            header('Location: login.php');
            exit;
        }
    }
}
?>