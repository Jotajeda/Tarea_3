<?php
class Rectangulo {
    private float $ancho;
    private float $alto;

    public function __construct(float $ancho, float $alto) {
        $this->ancho = $ancho;
        $this->alto = $alto;
    }

    public function calcular_area() {
        return $this->ancho * $this->alto; // Área = base * altura
    }

    public function calcular_perimetro() {
        return 2 * ($this->ancho + $this->alto); // Perímetro = suma de todos los lados
    }
}

// Prueba en el navegador
$rect = new Rectangulo(10, 5);
echo "Área: " . $rect->calcular_area() . "<br>";
echo "Perímetro: " . $rect->calcular_perimetro();
?>