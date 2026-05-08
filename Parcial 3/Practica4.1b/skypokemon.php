<?php
require_once 'pokemon.php';

class SkyPokemon extends Pokemon{
    //propiedad
    private string $clima;

    //constructor
    public function __construct($nombre, $tipo, $nivel, $clima){
        parent::__construct($nombre, $tipo, $nivel);
        $this->clima = $clima;
    }

    //override
    public function atacar(){
        return "{$this->nombre} usa un ataque en clima {$this->clima}!!";
    }
}