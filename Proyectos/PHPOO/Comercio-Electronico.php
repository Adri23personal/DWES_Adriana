<?php

// Producto del comercio
class Producto
{
    private $id;
    private $nombre;
    private $precio;
    private $stock;

    public function __construct($id, $nombre, $precio, $stock)
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->setPrecio($precio);
        $this->setStock($stock);
    }

    // Getters
    public function getId()
    {
        return $this->id;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getPrecio()
    {
        return $this->precio;
    }

    public function getStock()
    {
        return $this->stock;
    }

    // Setters
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function setPrecio($precio)
    {
        if ($precio >= 0) {
            $this->precio = $precio;
        }
    }

    public function setStock($stock)
    {
        if ($stock >= 0) {
            $this->stock = $stock;
        }
    }

    // Destructor
    public function __destruct()
    {
        echo "Conexión cerrada: {$this->id}<br>";
    }
}

// Cliente del comercio
class Cliente
{
    private $nombre;
    private $email;

    public function __construct($nombre, $email)
    {
        $this->nombre = $nombre;
        $this->email = $email;
    }

    // Getters
    public function getNombre()
    {
        return $this->nombre;
    }

    public function getEmail()
    {
        return $this->email;
    }

    // Setters
    public function setEmail($email)
    {
        $this->email = $email;
    }

    // Destructor
    public function __destruct()
    {
    }
}

// Ejemplo de creación de Producto y Cliente
$producto1 = new Producto(1, 'Videojuego', 50, 10);
$cliente1 = new Cliente('Laura', 'laura@email.com');

// Realizar la compra
$cantidad = 3;
$total = $producto1 -> getPrecio() * $cantidad;

// Resultado
echo 'Cliente: ' . $cliente1->getNombre() . '<br>';
echo 'Producto: ' . $producto1->getNombre() . '<br>';
echo 'Total a pagar: ' . $total . ' €<br>';