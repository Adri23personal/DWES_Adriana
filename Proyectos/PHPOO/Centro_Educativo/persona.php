<?php
// Crear Clase

class Persona {
  public $nombre;
  public $apellido;
  public $dni;
  public $fechaNacimiento;
  public $sexo;
  public $nacionalidad;
  public $fechaEmision;
  public $fechaValidez;
  public $numSoporte;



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
  $numSoporte) {


  $this->nombre = $nombre;
  $this->apellido = $apellido;
  $this->dni = $dni;
  $this->fechaNacimiento = $fechaNacimiento;
  $this->sexo = $sexo;
  $this->nacionalidad = $nacionalidad;
  $this->fechaEmision = $fechaEmision;
  $this->fechaValidez = $fechaValidez;
  $this->numSoporte = $numSoporte;
}

// Getters
public function getNombre() {
    return $this->nombre;
    }

public function getApellido() {
        return $this->apellido;
    }

public function getDni() {
        return $this->dni;
    }

public function getFechaNacimiento() {
        return $this->fechaNacimiento;
    }

public function getSexo() {
        return $this->sexo;
    }

public function getNacionalidad() {
        return $this->nacionalidad;
    }

public function getFechaEmision() {
        return $this->fechaEmision;
    }
public function getFechaValidez() {
        return $this->fechaValidez;
    }

public function getNumSoporte() {
        return $this->numSoporte;
    }


// Setters
public function setNombre($nombre) {
      $this->nombre = $nombre;
    }

public function setApellido($apellido) {
      $this->apellido = $apellido;
    }

public function setDni($dni) {
      $this->dni = $dni;
    }

public function setFechaNacimiento($fechaNacimiento) {
      $this->fechaNacimiento = $fechaNacimiento;
    }

public function setSexo($sexo) {
      $this->sexo = $sexo;
    }

public function setNacionalidad($nacionalidad) {
      $this->nacionalidad = $nacionalidad;
    }

public function setFechaEmision($fechaEmision) {
      $this->fechaEmision = $fechaEmision;
    }

public function setFechaValidez($fechaValidez) {
      $this->fechaValidez = $fechaValidez;
    }

public function setNumSoporte($numSoporte) {
      $this->numSoporte = $numSoporte;
    }

// Destructor
public function __destruct() {
        echo "Conexión cerrada: {$this->nombre}<br>";
    }

}

// Prueba con objeto
$persona1 = new Persona(
  "Carmen",
  "Española Española",
  "99999999R",
  "1980-01-01",
  "F",
  "ESP",
  "2021-06-02",
  "2031-05-02",
  "CAA000000"
);
?>