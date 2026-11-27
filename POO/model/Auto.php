<?php 
require_once __DIR__.'/Vehiculo.php';
class auto extends vehiculo{
private $numeroPuertas;
public function __constructor ( $marca, $estado, $numeroPuertas){
    parent::__constructor($marca,$estado,"Auto");
    $this->$numeroPuertas =$numeroPuertas; 
}
public function getNumeroPuertas(){
    return $this-> numeroPuertas;
}
public function setNumeroPuertas($numeroPuertas){
    $this-> numeroPuertas = $numeroPuertas;
}

	public function MostrarInfo()
    {
        return parent::MostrarInfo()." | Puertas:{$this->numeroPuertas}";
    }
}