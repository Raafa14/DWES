<?php 

class Nota {

private string $titulo;
private string $texto;
private int $creacion;
private static $ultima;
private static $fecha;

public function __construct(string $titu, string $text) {

    $this->titulo = $titu;
    $this->texto = $text;
    $this->creacion = time();
    self::$ultima = $this->titulo;
    self::$fecha = $this->creacion;

}

public function getTitulo() {
    return $this->titulo;
}

public function getTexto() {
    return $this->texto;
}

public function getCreacion() {
    return $this->creacion;
}

public static function getUltima() {
    return self::$ultima;
}

public static function getFecha() {
    return self::$fecha;
}

public static function setUltima($titulo) {
    self::$ultima = $titulo;
}

public static function setFecha($fecha) {
    self::$fecha = $fecha;
}

}

?>