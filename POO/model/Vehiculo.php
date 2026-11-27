<?php
class vehiculo{
    private $marca;
    private $estado;
    private $tipo;

public function __constructor ($marca, $estado, $tipo){
    $this->marca =$marca;
    $this->estado =$estado;
    $this->tipo =$tipo;
}

public function getMarca(){
    return $this-> marca;
}


public function getEstado(){
    return $this-> estado;
}


public function getTipo(){
    return $this-> tipo;
}


public function setMarca($marca){
    $this-> marca = $marca;
}


public function setEstado($estado){
    $this-> estado = $estado;
}


public function setTipo($tipo){
    $this-> tipo = $tipo;
}


public function MostrarInfo(){
    return "Marca:{$this->marca} | Estado:{$this->estado}| Tipo:{$this->tipo}";
}
}