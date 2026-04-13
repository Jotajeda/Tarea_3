<?php
class Coche {
    private string $marca;
    private string $modelo;
    private int $velocidad_actual = 0; //
    private bool $esta_encendido = false; //

    public function __construct($marca, $modelo) {
        $this->marca = $marca;
        $this->modelo = $modelo;
    }

    public function encender() {
        $this->esta_encendido = true; //
    }

    public function apagar() {
        $this->esta_encendido = false;
        $this->velocidad_actual = 0; //
    }

    public function acelerar($v) {
        if ($this->esta_encendido) {
            $this->velocidad_actual += $v; //
        }
    }

    public function frenar($v) {
        $this->velocidad_actual -= $v;
        if ($this->velocidad_actual < 0) $this->velocidad_actual = 0; //
    }
}

// Prueba
$c = new Coche("Toyota", "Corolla");
$c->encender();
$c->acelerar(50);
echo "Coche encendido y acelerando...";
?>