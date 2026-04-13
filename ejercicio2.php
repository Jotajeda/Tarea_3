<?php // Toda página PHP debe empezar con esta etiqueta [cite: 250]

class CuentaBancaria {
    // 1. Atributos: Son las características (lo que "tiene" la clase) [cite: 179]
    private string $titular;
    private float $saldo;

    // 2. Constructor: Se ejecuta solo una vez cuando "creas" la cuenta [cite: 254]
    public function __construct(string $nombre, float $montoInicial = 0) {
        $this->titular = $nombre;
        $this->saldo = $montoInicial;
    }

    // 3. Métodos: Son las acciones (lo que "hace" la clase) [cite: 183]
    public function depositar(float $cantidad) {
        $this->saldo += $cantidad; // Suma al saldo actual [cite: 184]
    }

    public function retirar(float $cantidad) {
        // Validación: Solo retira si hay dinero suficiente [cite: 185, 186]
        if ($cantidad <= $this->saldo) {
            $this->saldo -= $cantidad;
            return "Retiro exitoso.";
        } else {
            return "Fondos insuficientes.";
        }
    }

    public function consultar_saldo() {
        return $this->saldo; // Devuelve el dinero que queda [cite: 187]
    }
}

// --- PARTE PARA PROBAR EL CÓDIGO ---
$miCuenta = new CuentaBancaria("Tu Nombre", 100); // Creas el objeto
$miCuenta->depositar(50); // Metes 50
echo "Saldo actual: " . $miCuenta->consultar_saldo(); // Debería decir 150
?>