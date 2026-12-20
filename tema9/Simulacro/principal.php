<?php
// 1. SIEMPRE antes de session_start(): si PHP lee la sesión antes de conocer la clase Nota,
// creará un objeto roto de tipo __PHP_Incomplete_Class al deserializar.
require_once __DIR__ . "/Nota.php";

// 2. Arranca la sesión
session_start();

$error = '';

// 3. Control de acceso (guardia): si no hay usuario logueado, expulsa a login.php
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
$usuario = $_SESSION['usuario'];

// 4. Inicialización en dos niveles (archivador -> carpeta del usuario)
// Solo crea el array si NO existe aún, para no borrar las notas previas
if (!isset($_SESSION['notas'])) {
    $_SESSION['notas'] = [];
}
if (!isset($_SESSION['notas'][$usuario])) {
    $_SESSION['notas'][$usuario] = [];
}

// 5. Restauración de atributos estáticos desde la sesión (si ya existen)
if (isset($_SESSION['ultima']) && isset($_SESSION['fecha'])) {
    Nota::setUltima($_SESSION['ultima']);
    Nota::setFecha($_SESSION['fecha']);
}

// 6. Cierre de sesión: unset() borra SOLO el usuario actual.
// NO uses session_destroy(), porque borraría las notas y la última nota de todos los usuarios.
if (isset($_POST['cerrar'])) {
    unset($_SESSION['usuario']);
    header('Location: login.php');
    exit;
}

// 7. Creación de una nueva nota (POST)
if (isset($_POST['enviar'])) {
    $titulo = trim($_POST['titulo']);
    $textarea = trim($_POST['textarea']);

    // Valida que ninguno de los dos esté vacío (OR lógico: ||)
    if ($titulo === '' || $textarea === '') {
        $error = 'El titulo y el text area, no deben de estar vacio.';
    } else {
        $nota = new Nota($titulo, $textarea);

        // Guarda los nuevos valores estáticos en sesión para que sobrevivan a la recarga
        $_SESSION['ultima'] = Nota::getUltima();
        $_SESSION['fecha'] = Nota::getFecha();

        // Serializa el objeto Nota a texto plano y lo añade al array del usuario actual
        $_SESSION['notas'][$usuario][] = serialize($nota);

        // Patrón PRG (Post/Redirect/Get): redirige por GET para que al pulsar F5 no se duplique la nota
        header('Location: principal.php');
        exit;
    }
}

// 8. Lectura de la nota seleccionada por GET (?ver=0, ?ver=1, ...)
$notaSeleccionada = null;
if (isset($_GET['ver'])) {
    $id = (int) $_GET['ver']; // Fuerza entero para evitar valores raros en la URL
    if (isset($_SESSION['notas'][$usuario][$id])) {
        $notaSeleccionada = unserialize($_SESSION['notas'][$usuario][$id]);
    }
}
?>