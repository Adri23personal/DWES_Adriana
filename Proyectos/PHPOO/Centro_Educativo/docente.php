<?php

// Clase Docente que hereda de Persona
class Estudiante extends Persona {

    // Atributos de Docente
    public $modalidad;
    public $cantidadAlumnos;
    public $horasTotales;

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
        $modalidad,
        $cantidadAlumnos,
        $horasTotales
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
        $this->modalidad = $modalidad;
        $this->cantidadAlumnos = $cantidadAlumnos;
        $this->horasTotales = $horasTotales;
    }




    // Getters propios
    public function getModalidad() {
        return $this->modalidad;
    }

    public function getCantidadAlumnos() {
        return $this->cantidadAlumnos;
    }

    public function getHorasTotales() {
        return $this->horasTotales;
    }

    // Setters propios
    public function setModalidad($modalidad) {
        $this->modalidad = $modalidad;
    }

    public function setCantidadAlumnos($cantidadAlumnos) {
        $this->cantidadAlumnos = $cantidadAlumnos;
    }

    public function sethorasTotales($horasTotales) {
        $this->horasTotales = $horasTotales;
    }

    // Destructor
    public function __destruct() {
        echo "Docente eliminado: {$this->nombre}<br>";
    }
}


// Crear objeto
$docente1 = new Estudiante(
    "Adriana",
    "Gutiérrez",
    "12345678A",
    "2003-09-23",
    "f",
    "ESP",
    "2026-06-02",
    "2036-05-02",
    "CAA000001",
    "Presencial",
    90,
    120
);

?>