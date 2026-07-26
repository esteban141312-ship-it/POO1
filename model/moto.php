<?php
require_once __DIR__ . "/vehiculo.php";

class moto extends vehiculo {
    //atributo propio de moto
    private $cilindrada;


   
    public function __construct($marca, $estado, $cilindrada)
    {
        //llama al padre (reutilización)
        parent::__construct($marca, "moto", $estado);


        //inicializamos del atributo propio de moto

        $this->cilindrada = $cilindrada;
    }

    //getters y setters propias de motos

    public function getcilindrada(){
        return $this->cilindrada;
    }

     public function setcilindrada($cilindrada){
         $this->cilindrada = $cilindrada;
    }

   
    public function mostrarinfo()
    {
        return parent::mostrarinfo() . " | cilindrada: {$this->cilindrada} cc."; 
    }

}


