<?php
class Cuadrado extends Rectangulo {
    public function __construct($lado) {
        // Un cuadrado es un rectángulo donde base y altura son iguales
        parent::__construct($lado, $lado, "Cuadrado");
    }
}