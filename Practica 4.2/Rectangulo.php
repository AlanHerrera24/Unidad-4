<?php
class Rectangulo extends Figura {
    protected $base;
    protected $altura;

    public function __construct($base, $altura, $nombre = "Rectángulo") {
        parent::__construct($nombre);
        $this->base = $base;
        $this->altura = $altura;
    }

    public function area() {
        return $this->base * $this->altura;
    }

    public function perimetro() {
        return 2 * ($this->base + $this->altura);
    }
}