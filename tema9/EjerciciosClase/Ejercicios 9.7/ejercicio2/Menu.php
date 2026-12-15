<?php 
class Menu {

private string $nombre;
private array $titulo;
private array $enlace;

public function __construct(string $nombre) {

    $this->nombre = $nombre;
    $this->titulo = [];
    $this->enlace = [];
    
}

public function getNombre() {
    return $this->nombre;
}

public function addElemento($tit, $enl) {
    $this->titulo[] = $tit;
    $this->enlace[] = $enl;
}

public function mostrarHorizontal() {
    for ($i = 0; $i < count($this->titulo); $i++) {
        echo '<a href="' . $this->enlace[$i] . '">'. $this->titulo[$i] . "</a> | ";
    }
}

public function mostrarVertical() {
    for ($i = 0; $i < count($this->titulo); $i++) {
        echo '<a href="' . $this->enlace[$i] . '">'. $this->titulo[$i] . "</a><br> ";
    }
}

}?>