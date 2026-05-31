# Proyecto 01: Examen contra reloj

## 1. Nombre del proyecto
**Módulo de Abstracción de Entidades Básicas (Paquetes y Sensores)**

## 2. Objetivo del proyecto
El objetivo de este proyecto es comprender e implementar los fundamentos iniciales de la Programación Orientada a Objetos (POO) mediante la abstracción del mundo real para la creación de clases, la definición de propiedades con modificadores de acceso básicos y la correcta instanciación de objetos en el lenguaje PHP.

## 3. Problema que resuelve
En sistemas de monitoreo y logística, la gestión desorganizada de datos dispersos provoca errores de consistencia. Este proyecto resuelve la necesidad de centralizar y modelar de forma estructurada las características individuales de los componentes de hardware (como sensores de medición) y de los elementos de carga (como paquetes de envío), asegurando una plantilla limpia para la manipulación independiente de cada registro[cite: 6, 7, 8].

## 4. Tecnologías utilizadas
* **Lenguaje:** PHP 8.x[cite: 6, 7, 8]
* **Entorno / Servidor Local:** XAMPP (Apache)
* **Herramientas de Control:** Git y GitHub

## 5. Conceptos aplicados (según temario)
* **Clases y Objetos:** Creación de las estructuras de software `paquete` y `sensor` para representar entidades físicas[cite: 6, 7].
* **Propiedades / Atributos:** Definición de características de las entidades como `$codigoSeguimiento`, `$pesoKilogramos`, `$id` y `$marca`[cite: 6, 7].
* **Modificadores de Acceso (Visibilidad):** Uso de propiedades `public` para acceso general y propiedades `private` (como `$costointerno` en la clase paquete) para restringir el acceso directo fuera del entorno de la clase.
* **Instanciación:** Uso de la palabra reservada `new` para crear múltiples instancias independientes (`$paqueteA`, `$paqueteB`, `$sensor1`) en memoria.
* **Composición de Clases:** Uso de objetos nativos del sistema (como `new DateTime()`) asignados directamente a atributos de nuestras clases de control (`$ultimaLectura`)[cite: 8].

## 6. Capturas de pantalla
*(Estructura de evidencias referenciadas desde la carpeta del proyecto según `image_f86afd.png`)*:
* **Formulario de entrada / Vista general de la aplicación:** `![Index del Proyecto](capturas/Captura_index.png)`
* **Implementación técnica de la entidad de carga:** `![Clase Paquete](capturas/CapturaPaquete.png)`
* **Estructura de la entidad de medición:** `![Clase Sensor](capturas/CapturaSensor.png)`

## 7. Instrucciones de ejecución
1. Asegúrate de tener instalado **XAMPP** en tu sistema.
2. Copia la carpeta completa de este proyecto (`Proyecto_01_NombreProyecto`) dentro del directorio de despliegue del servidor local, comúnmente ubicado en `C:/xampp/htdocs/`.
3. Inicia los servicios del servidor web **Apache** desde el Panel de Control de XAMPP.
4. Abre el navegador web de tu preferencia (Chrome, Edge, Firefox, etc.).
5. Ingresa a la siguiente dirección en la barra de URL para ejecutar el código:
```text
   http://localhost/Proyecto_01_NombreProyecto/codigo/index.php
##8.Reflexion
Aprendi como funciona mas o menos los objetos, lo dificil o complicado fue como marcar las cosas osea las flechas y demas, mejoraria claramente la estructura y quizas agregarle un index