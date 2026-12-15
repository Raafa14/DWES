<?php 

class Empleado {

private $nombre;
private $sueldo;

public function __construct($nom, $sue) {
    $this->nombre = $nom; 
    $this->sueldo = $sue;
}

public function getNombre() {
    return $this->nombre;
}

public function getSueldo() {
    return $this->sueldo;
}

// public function setSueldo() {
//     $this->sueldo = $sue;
// }

public function asigna($nombre, $sueldo) {
    if ($nombre === $this->nombre) {
        if ($this->sueldo < 0) {
            $this->sueldo = 0;
        } else {
            $this->sueldo = $sueldo;
        }
    }
}

public function imprimirNombre() {
    if ($this->sueldo > 3000) {
        echo $this->nombre . ", Debes pagar impuestos rata";
    } else {
        echo $this->nombre . ", No paga impuestos";
    }
}

}

?>