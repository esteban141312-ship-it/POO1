<?php
require_once __DIR__ . "/vehiculo.php";

class auto extends vehiculo {
    private $numeropuertas;


    
    public function __construct($marca, $estado, $numeropuertas)
    {
      parent::__construct($marca, "auto", $estado);
      $this->numeropuertas = $numeropuertas;
    }


    //getter y setters

    public function getnumeropuertas(){
        return $this->numeropuertas;
    }

    public function setnumeropuertas($numeropuertas){
       $this->numeropuertas = $numeropuertas;

    }

   
    public function mostrarinfo()
    {
        return parent::mostrarinfo() . " | numero de puertas: {$this->numeropuertas} " ;
    }
}


