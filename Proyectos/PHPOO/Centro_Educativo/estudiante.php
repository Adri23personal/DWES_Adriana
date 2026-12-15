<?php

// Clase Estudiante que hereda de Persona
class Estudiante extends Persona {

    // Atributos de Estudiante
    public $curso;
    public $grupo;
    public $notaMedia;

    // Constructor
    public function __construct(
        $nombre,
        $apellido,
        $dni,
        $fechaNacimiento,
        $sexo,
        $nacionalidad,
        $fechaEmision,
        $fechaValidez,
        $numSoporte,
        $curso,
        $grupo,
        $notaMedia
    ) {

        parent::__construct(
            $nombre,
            $apellido,
            $dni,
            $fechaNacimiento,
            $sexo,
            $nacionalidad,
            $fechaEmision,
            $fechaValidez,
            $numSoporte
        );

        // Inicializar
        $this->curso = $curso;
        $this->grupo = $grupo;
        $this->notaMedia = $notaMedia;
    }

    // Getters propios
    public function getCurso() {
        return $this->curso;
    }

    public function getGrupo() {
        return $this->grupo;
    }

    public function getNotaMedia() {
        return $this->notaMedia;
    }

    // Setters propios
    public function setCurso($curso) {
        $this->curso = $curso;
    }

    public function setGrupo($grupo) {
        $this->grupo = $grupo;
    }

    public function setNotaMedia($notaMedia) {
        $this->notaMedia = $notaMedia;
    }

    // Destructor
    public function __destruct() {
        echo "Estudiante eliminado: {$this->nombre}<br>";
    }
}


// Crear objeto
$estudiante1 = new Estudiante(
    "Carlos",
    "García",
    "12345678A",
    "2005-04-15",
    "M",
    "ESP",
    "2023-06-02",
    "2033-05-02",
    "CAA000001",
    "Desarrollo de Aplicaciones Web",
    "2A",
    8.5
);

?>