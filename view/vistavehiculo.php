<?php
class vistavehiculo {
    /** @param vehiculo $vehiculo */

    public function mostrarvehiculo(vehiculo $vehiculo) {
        echo $vehiculo->mostrarinfo();
    }

    public function mostrarseparador(){
        echo str_repeat( "-",60);
    }




    /** @param string $titulo  */
    public function mostrartitulo($titulo){
        echo "=== {$titulo} ===";
    }
}
