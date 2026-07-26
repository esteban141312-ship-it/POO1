<?php
require_once __DIR__ . "/controller/controladorvehiculo.php";
require_once __DIR__ . "/view/vistavehiculo.php";

$vista = new vistavehiculo();
$controlador = new controladorvehiculo($vista);

$controlador->demostrar();



