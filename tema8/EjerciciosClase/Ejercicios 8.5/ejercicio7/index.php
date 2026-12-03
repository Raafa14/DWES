<?php 
// Funcion para sobreescribir o ampliar
function escribirNumerosMod (array $arrayNums, string $modo = "ampliar") {

    if ($modo === "ampliar") {
        $archivo = fopen("datos.txt", "a");
    } else if ($modo === "sobreescribir") {
        $archivo = fopen("datos.txt", "w");
    }

    foreach ($arrayNums as $numero) {
        fwrite($archivo, $numero . PHP_EOL);
    }
    fclose($archivo);
    
};
// Funcion para leer archivo
function leerContenidoFichero(string $rutaArchivo = "datos.txt") {
    $archivo = fopen($rutaArchivo, "r");
    while(!feof($archivo)) {
        $linea = fgets($archivo);
        echo $linea . "<br>";
    }
    fclose($archivo);
};

$numeros1 = [
    2, 8, 14
];
$numeros2 = [
    33, 11, 16
];
$numeros3 = [
    4, 99, 12
];

escribirNumerosMod($numeros1, "sobreescribir");
leerContenidoFichero("datos.txt");
echo "<hr>";
escribirNumerosMod($numeros2, "ampliar");
leerContenidoFichero("datos.txt");
echo "<hr>";
escribirNumerosMod($numeros3, "sobreescribir");
leerContenidoFichero("datos.txt");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>