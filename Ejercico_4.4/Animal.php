<?php
abstract class Animal {
    //las propiedades
    protected $nombre;
    protected $edad;
    protected $peso;
    protected $especie;
    protected $habitat;
    
    // Constructor
    public function __construct($nombre, $edad, $peso, $especie, $habitat) {
        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->peso = $peso;
        $this->especie = $especie;
        $this->habitat = $habitat;
    }

 // Getters y Setters
    public function getNombre() {
        return $this->nombre;
    }
    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }
    public function getEdad() {
        return $this->edad;
    }
    public function setEdad($edad) {
        $this->edad = $edad;
    }
    public function getPeso() {
        return $this->peso;
    }
    public function setPeso($peso) {
        $this->peso = $peso;
    }
    public function getEspecie() {
        return $this->especie;
    }
    public function setEspecie($especie) {
        $this->especie = $especie;
    }
    public function getHabitat() {
        return $this->habitat;
    }
    public function setHabitat($habitat) {
        $this->habitat = $habitat;
    }

    // Abstracto, mas no picaso
    abstract public function cazar();
    abstract public function defenderse();
    abstract public function comunicarse();
    abstract public function migrar();
    abstract public function cuidarCria();
    abstract public function adaptarse();

    // __tostring
    public function __toString() {
                return "Nombre: {$this->nombre}
        Edad: {$this->edad}
        Peso: {$this->peso} kg
        Especie: {$this->especie}
        Habitat: {$this->habitat}";
            }
        }

// Ave
class Ave extends Animal {

    private $tipoPico;
    //Metodo constructor
    public function __construct($nombre, $edad, $peso, $especie, $habitat, $tipoPico) {
        parent::__construct($nombre, $edad, $peso, $especie, $habitat);
        $this->tipoPico = $tipoPico;
    }
    public function cazar() {
        return "El ave caza desde el aire.";
    }
    public function defenderse() {
        return "El ave usa sus garras para defenderse.";
    }
    public function comunicarse() {
        return "El ave canta y emite sonidos tan incomprensibles pero hermosos.";
    }
    public function migrar() {
        return "El ave migra durante el invierno.";
    }
    public function cuidarCria() {
        return "El ave alimenta a sus crías en el nido.";
    }
    public function adaptarse() {
        return "El ave adapta al nuevo depredador incluido por descuido humano.";
    }
}

//peces(><-°>)
class Pez extends Animal {

    private $tipoAgua;
    //constructor
    public function __construct($nombre, $edad, $peso, $especie, $habitat, $tipoAgua) {
        parent::__construct($nombre, $edad, $peso, $especie, $habitat);
        $this->tipoAgua = $tipoAgua;
    }
 
    public function cazar() {
        return "El pez caza animales pequeños en el agua.";
    }
    public function defenderse() {
        return "El pez se esconde entre corales.";
    }
    public function comunicarse() {
        return "El pez usa movimientos y vibraciones(glu, glu).";
    }
    public function migrar() {
        return "El pez migra por corrientes marinas.";
    }
    public function cuidarCria() {
        return "El pez protege sus huevos.";
    }
    public function adaptarse() {
        return "El pez adapta su cuerpo a la presion y a la profundidad que se encuentra.";
    }
}

// mamifero
class Mamifero extends Animal {

    private $numPatas;
    //constructor
    public function __construct($nombre, $edad, $peso, $especie, $habitat, $numPatas) {
        parent::__construct($nombre, $edad, $peso, $especie, $habitat);
        $this->numPatas = $numPatas;
    }
    public function cazar() {
        return "El mamífero persigue a su presa.";
    }
    public function defenderse() {
        return "El mamífero usa fuerza física.";
    }
    public function comunicarse() {
        return "El mamífero emite gruñidos y/o ladridos.";
    }
    public function migrar() {
        return "El mamífero busca zonas cálidas y con mayor alimentos.";
    }
    public function cuidarCria() {
        return "El mamífero alimenta a sus crías.";
    }
    public function adaptarse() {
        return "El mamífero cambia su pelaje segun la epoca.";
    }
}

//Polimorfismo

//aqui ponemos los animales
$animales = [
    new Ave("Piolín", 2, 0.5, "Canario", "Jaula", "Corto"),
    new Pez("Nemo", 1, 0.2, "Pez Payaso", "Arrecife", "Salada"),
    new Mamifero("Simba", 5, 190, "León", "Sabana", 4)
];

// aqui sucede la magia se recorre el arreglo demostrando el polimorfismo
foreach ($animales as $animal) {
    echo "<h3>Información del Animal:</h3>";
   //aqui se llama el tosting
    echo nl2br($animal) . "<br><br>"; 
    //
    echo "<strong>Comportamientos:</strong><br>";
    echo "| " . $animal->cazar() . "|<br>";
    echo "| " . $animal->defenderse() . "|<br>";
    echo "| " . $animal->comunicarse() . "|<br>";
    echo "| " . $animal->migrar() . "|<br>";
    echo "| " . $animal->cuidarCria() . "|<br>";
    echo "| " . $animal->adaptarse() . "|<br>";
    
    echo "<hr>";
}
?>