<?php 
require_once __DIR__.'/Vehiculo.php';
class moto extends vehiculo{
private $cilindraje;
public function __constructor ($marca, $estado, $cilindraje){
    parent::__constructor($marca,$estado,"Moto");
    $this->$cilindraje =$cilindraje; 
}
public function getCilindraje(){
    return $this-> cilindraje;
}
public function setCilindraje($cilindraje){
    $this-> cilindraje = $cilindraje;
}

#[Override]
	public function MostrarInfo()
    {
        return parent::MostrarInfo(). " | Cilindraje:{$this->cilindraje}";
    }
}