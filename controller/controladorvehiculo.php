<?php
//importacion de las clases del modelo que el controller usara
require_once __DIR__ . "/../model/vehiculo.php";
require_once __DIR__ . "/../model/auto.php";
require_once __DIR__ . "/../model/moto.php";


//importacion a la view que el controller usara
require_once __DIR__ . "/../view/vistavehiculo.php";

class controladorvehiculo {
    private $vista;

    /** @param vistavehiculo $vista  */

    public function __construct(vistavehiculo $vista)
    {
        $this-> vista = $vista;
    }

    public function demostrar(){
        //titulo inicial
        $this->vista->mostrartitulo("demostracion POO -- vehiculos (MVC)");

        $vehiculos = array(
            new vehiculo("generico","vehiculo",true),
            new auto("toyota", false, 5),
            new auto("renault",false, 2),
            new moto("yamaha", true, 350)

        );

        $this->vista->mostrarseparador();
        foreach($vehiculos as $vehiculo){
            $this->vista->mostrarvehiculo($vehiculo);

        }

        $this->vista->mostrarseparador();

        echo "<vr>";

        echo " pilares POO aplicados <br>";
        echo " - encapsulamiento: atributos privados (marca, tipo, estado). <br>";
        echo " - herencia: auto y moto heredan de vehiculo <br>" ;
        echo " - polimorfismo: mostrarinfo() se comporta distinto en cada subclase <br>";

    }



}

