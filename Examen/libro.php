<?php
class Libro {
    public $ISBN;
    public $titulo;
    public $autor;
    public $año;
    public $editorial;

    /* CONSTRUCTOR */
    public function __construct($ISBN, $titulo, $autor, $año, $editorial)
    {
        $this->ISBN = $ISBN;
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->año = $año;
        $this->editorial = $editorial;

    }

    /* GETTERS */
     public function getISBN() {
        return $this->ISBN;
    }
    
    public function getTitulo() {
        return $this->titulo;
    }

    public function getAutor() {
        return $this->autor;
    }

    public function getAño() {
        return $this->año;
    }

    public function getEditorial() {
        return $this->editorial;
    }

    /* SETTERS */
    public function setISBN($ISBN) {
        $this->ISBN = $ISBN;
    }

    public function setTitulo($titulo) {
        $this->titulo = $titulo;
    }

    public function setAutor($autor) {
        $this->autor = $autor;
    }

    public function setAño($año) {
        $this->año = $año;
    }

    public function setEditorial($editorial) {
        $this->editorial = $editorial;
    }

    /* DESTRUCTOR */
    public function __destruct() {
        echo "Conexión cerrada: {$this->ISBN}<br>";
        echo "Conexión cerrada: {$this->titulo}<br>";
        echo "Conexión cerrada: {$this->autor}<br>";
        echo "Conexión cerrada: {$this->año}<br>";
        echo "Conexión cerrada: {$this->editorial}<br>";
    }

}

/* NUEVO OBJETO */
$libro1 = new Libro(1234567891, 'El señor de los anillos', 'J.R.R Tolkien', 1995, 'Penguin Random House');

?>