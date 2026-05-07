<?php
require_once 'Docente.php';
require_once 'Alumno.php';
$docente1 = new Docente("Roberto", "Solis", "Robles", 45, "Sistemas", "M.C.", 15);
$docente2 = new Docente("Ana", "Lopez", "Martinez", 38, "Matemáticas", "Dr.", 10);
$docente3 = new Docente("Bruce","Wayne","Perez",38,"Etica","M.C", 30);
$docente4 = new Docente("Otoniel","Miralobos","Ortega", 40, "Crimenes", "Dr.", 20);
$alumno1 = new Alumno("Alonso", "Lira", "Espinoza", 20, "Sistemas", 9.3, 5);
$alumno2 = new Alumno("María", "Gomez", "Perez", 19, "Matemáticas", 8.7, 3);
$alumno3 = new Alumno("Emiliano","Gonzales","israel",15, "Etica", 9.7, 4);
$alumno4 = new Alumno("Fenomeno","Horseman","Gonzales", 28, "Crimenes", 7.8, 2);
echo $docente1->obtenerNombreCompleto() . "<br>";
echo $docente2->obtenerNombreCompleto() . "<br>";
echo $docente3->obtenerNombreCompleto() . "<br>";
echo $docente4->obtenerNombreCompleto() . "<br>";
echo $alumno1->obtenerNombreCompleto() . "<br>";
echo $alumno2->obtenerNombreCompleto() . "<br>";
echo $alumno3->obtenerNombreCompleto() . "<br>";
echo $alumno4->obtenerNombreCompleto() . "<br>";
?>