<?php 

function escribirNumerosMod (array $arrayNums, string $modo) {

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