<?php
class Libro {
    private string $titulo;
    private string $autor;
    private int $numero_paginas;

    public function __construct($titulo, $autor, $paginas) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->numero_paginas = $paginas;
    }

    public function mostrar_info() {
        echo "El libro '{$this->titulo}' por '{$this->autor}' tiene {$this->numero_paginas} páginas.";
    }

    public function es_largo() {
        return $this->numero_paginas > 500; // Devuelve true si es mayor a 500
    }
}

// Prueba
$miLibro = new Libro("Cien años de soledad", "Gabriel García Márquez", 471);
$miLibro->mostrar_info();
echo $miLibro->es_largo() ? " Es un libro largo." : " No es un libro largo.";
?>