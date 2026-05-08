<?php
class Triangulo extends Figura {
    private $base;
    private $altura;

    public function __construct($base, $altura) {
        parent::__construct("Triángulo");
        $this->base = $base;
        $this->altura = $altura;
    }

    public function area() {
        return ($this->base * $this->altura) / 2;
    }

    public function perimetro() {
        // Teorema de Pitágoras para la hipotenusa: a^2 + b^2 = c^2
        $hipotenusa = sqrt(pow($this->base, 2) + pow($this->altura, 2));
        return $this->base + $this->altura + $hipotenusa;
    }
}