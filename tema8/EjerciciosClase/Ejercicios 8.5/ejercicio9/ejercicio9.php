<?php 
    $origen1 = "";
    $origen2 = "";
    $destino = "";
if (isset($_POST['enviar'])) {
    $origen1 = $_POST['origen1'] . ".txt";
    $origen2 = $_POST['origen2'] . ".txt";
    $destino = $_POST['destino'] . ".txt";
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
            font-weight: bold;
        }
        .correcto {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>
    
    <form action="" method="post">
        Introduce el fichero para archivo 1 (Sin .txt): <br>
        <input type="text" name="origen1" required><br>
        Introduce el fichero para archivo 2 (Sin .txt): <br>
        <input type="text" name="origen2" required><br>
        Y ahora a el archivo de texto destino (Sin .txt): <br>
        <input type="text" name="destino" required><br>
        <input type="submit" name="enviar" value="Enviar">
    </form>

    <?php 
    if (file_exists($origen1) && file_exists($origen2)) {
        echo "<p class='correcto'>Existen los archivo</p>";
        $archivo1 = fopen($origen1, "r");
        $archivo2 = fopen($origen2, "r");
        $archivoDestino = fopen($destino, "w");

        // OPCIONAL (NO REPETIDAS): Array para ir guardando las líneas que ya hemos escrito
        // $escritas = [];
    
        while (!feof($archivo1) || !feof($archivo2)) {
            if (!feof($archivo1)) {
                $linea1 = fgets($archivo1);
                if ($linea1 !== false) {
                    // Línea activa actual (escribe todas las líneas, aunque se repitan):
                    fwrite($archivoDestino, trim($linea1) . PHP_EOL);

                    // OPCIONAL (NO REPETIDAS): Si quisieras activar el filtro, comenta la línea de arriba y descomenta este bloque:
                    
                    // $texto1 = trim($linea1);
                    // if (!in_array($texto1, $escritas)) {
                    //     fwrite($archivoDestino, $texto1 . PHP_EOL);
                    //     $escritas[] = $texto1;
                    // }
                    
                }
            }
            if (!feof($archivo2)) {
                $linea2 = fgets($archivo2);
                if ($linea2 !== false) {
                    // Línea activa actual (escribe todas las líneas, aunque se repitan):
                    fwrite($archivoDestino, trim($linea2) . PHP_EOL);

                    // OPCIONAL (NO REPETIDAS): Si quisieras activar el filtro, comenta la línea de arriba y descomenta este bloque:
                
                    // $texto2 = trim($linea2);
                    // if (!in_array($texto2, $escritas)) {
                    //     fwrite($archivoDestino, $texto2 . PHP_EOL);
                    //     $escritas[] = $texto2;
                    // }
                    
                }
            }
        }
        fclose($archivo1);
        fclose($archivo2);
        fclose($archivoDestino);

        $archivoDestino = fopen($destino, "r");
        while (!feof($archivoDestino)) {
            $linea1 = fgets($archivoDestino);
            if ($linea1 !== false) {
                echo $linea1 . "<br>";
            }
        }
        fclose($archivoDestino);
        
    } else {
        echo "<p class='error'>ERROR: No existe los archivos</p>";
    }
?>
    
</body>
</html>