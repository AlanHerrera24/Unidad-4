<?php
class Circulo extends Figura {
    private $radio;

    public function __construct($radio) {
        parent::__construct("Círculo");
        $this->radio = $radio;
    }

    public function area() {
        return M_PI * pow($this->radio, 2);
    }

    public function perimetro() {
        return 2 * M_PI * $this->radio;
    }

    // Getter y Setter sugeridos por la guía de evaluación
    public function getRadio() { return $this->radio; }
    public function setRadio($radio) { $this->radio = $radio; }
}