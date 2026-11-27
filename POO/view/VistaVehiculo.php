<?php
class VistaVehiculo{

/**
 * @param Vehiculo $vehiculo
 */
public function MostrarVehiculo(Vehiculo $vehiculo){
    echo $vehiculo->MostrarInfo().PHP_EOL;
}

public function MostrarSeparador(){
    echo str_repeat('-',60).PHP_EOL;
}
/**
 * @param string $titulo 
 */
public function mostrarTitulo($titulo){
    echo PHP_EOL."=== {$titulo}===".PHP_EOL;
}
}