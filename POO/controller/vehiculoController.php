<?php
//se importan las clases de acuerdo al orden de creacion
require_once __DIR__ . "/../model/Vehiculo.php";
require_once __DIR__ . "/../model/Moto.php";
require_once __DIR__ . "/../model/Auto.php";
//se importa la vista 
require_once __DIR__ . "/../view/VistaVehiculo.php";

class vehiculoController{
    private $vista;
    /**
     * @param VistaVehiculo $vista
     */
    public function __construct(VistaVehiculo $vista)
    {
        $this->vista=$vista;
    }

    public function demostrar(){
        $this-> $vista -> mostrarTitulo("Demostracion del ejercicio");
        $vehiculos= array(
            new vehiculo("Generica","Disponible","Vehiculo"),
            new auto("ford","nuevo",2),
            new auto("cheverlolet", "Open box",4),
            new moto("susuki","usada",1800),
            new moto("yamaha","nuevo",250),
        );
    }
}