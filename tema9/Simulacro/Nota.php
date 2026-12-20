<?php 

class Nota {
    // Atributos de INSTANCIA: cada objeto `new Nota()` tiene su propia copia
    private string $titulo;
    private string $texto;
    private int $creacion;

    // Atributos ESTÁTICOS: pertenecen a la CLASE, son compartidos por todas las notas
    private static $ultima;
    private static $fecha;

    public function __construct(string $titu, string $text) {
        $this->titulo = $titu;
        $this->texto = $text;
        $this->creacion = time(); // Guarda el timestamp actual (segundos desde 1970)

        // Cada vez que nace una nota, actualiza la "pizarra común" de la clase
        self::$ultima = $this->titulo;
        self::$fecha = $this->creacion;
    }

    // Getters de instancia (se llaman desde un objeto: $n->getTitulo())
    public function getTitulo() {
        return $this->titulo;
    }

    public function getTexto() {
        return $this->texto;
    }

    public function getCreacion() {
        return $this->creacion;
    }

    // Getters y setters estáticos (se llaman desde la clase: Nota::getUltima())
    // Son obligatorios para poder restaurar los estáticos desde $_SESSION en cada recarga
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