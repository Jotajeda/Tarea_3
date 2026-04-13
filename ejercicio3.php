<?php
class Estudiante {
    private string $nombre;
    private array $calificaciones = []; // Una lista vacía 

    public function __construct(string $nombre) {
        $this->nombre = $nombre;
    }

    public function agregar_calificacion(float $nota) {
        $this->calificaciones[] = $nota; // Agrega la nota al final de la lista [cite: 230]
    }

    public function calcular_promedio() {
        if (count($this->calificaciones) == 0) return 0;
        
        $suma = array_sum($this->calificaciones); // Suma todas las notas
        return $suma / count($this->calificaciones); // Divide entre el total [cite: 232]
    }
}

// Prueba
$alumno = new Estudiante("Pedro");
$alumno->agregar_calificacion(18);
$alumno->agregar_calificacion(15);
echo "El promedio de Pedro es: " . $alumno->calcular_promedio();
?>