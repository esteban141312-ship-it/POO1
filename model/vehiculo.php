<?php

class vehiculo{
private string $marca;
private string $tipo;
private bool $estado;


public function __construct($marca,$tipo,$estado){
    $this->marca = $marca;
    $this->tipo = $tipo;
    $this->estado = $estado;
}

//getter
public function getmarca(){
    return $this->marca;
}

public function gettipo(){
    return $this->tipo;
}

public function getestado(){
    return $this->estado;
}

//setter

public function setmarca($marca){
    $this->marca = $marca;
}
public function settipo($tipo){
    $this->tipo = $tipo;
}
public function setestado($estado){
    $this->estado = $estado;
}


//

public function mostrarinfo(){
    return "marca : {$this->marca} | tipo: {$this->tipo} | estado: {$this->estado}";
}


}