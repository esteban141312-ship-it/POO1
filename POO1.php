<?php
class vehiculo {
    protected $marca;
    protected $tipo;
    protected $estado;

    public function __construct($marca, $tipo){
        $this->marca = $marca;
        $this->tipo = $tipo;
        $this->estado = "apagado";
    }



}
?>