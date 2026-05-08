<?php
require_once 'Figura.php';
require_once 'Circulo.php';
require_once 'Rectangulo.php';
require_once 'Triangulo.php';
require_once 'Cuadrado.php';

$figuras = [
    new Circulo(5),
    new Rectangulo(4, 6),
    new Triangulo(3, 4),
    new Cuadrado(4) // Verificación del desafío
];

foreach ($figuras as $fig) {
    $fig->mostrar();
    echo "Área: " . number_format($fig->area(), 2) . "\n";
    echo "Perímetro: " . number_format($fig->perimetro(), 2) . "\n";
    echo "--------------------------\n";
}