<?php
class Producto {
    private string $nombre;
    private float $precio;
    private int $stock;

    public function __construct($nombre, $precio, $stock) {
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    public function vender(int $cantidad) {
        if ($cantidad <= $this->stock) { // Valida si hay suficiente stock
            $this->stock -= $cantidad;
            return "Venta exitosa.";
        }
        return "No hay suficiente stock.";
    }

    public function reponer(int $cantidad) {
        $this->stock += $cantidad;
    }

    public function obtener_info() {
        return "Producto: {$this->nombre} | Precio: {$this->precio} | Stock: {$this->stock}";
    }
}

// Prueba
$produc = new Producto("Harina PAN", 1.20, 50);
echo $produc->vender(10) . "<br>";
echo $produc->obtener_info();
?>