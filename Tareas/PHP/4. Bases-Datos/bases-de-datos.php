<?php
// -------------------------
// Conexión de base de datos
// -------------------------

// I. Datos para relizar la conexión
// 1. Servidor
$servername = "localhost";

// 2. Usuario
$username = "username";

// 3. Clave
$password = "password";

// 4. Bases de datos (BD)
$dbname = "mydb";

// II. Crear la conexión

// 1. mysqli
$conn = new mysqli($servername, $username, $password, $dbname);

// 1.1. Checkear (comprobar) la conexión
if($conn -> connect_error) {
    die ("Conexión fallida: " . $conn -> connect_error);
}
echo "Conexión establecida correctamente:)";

// 1.2. Cerrar la conexión
// a) Programación Estructurada/Modular
mysqli_close($conn);

// b) Programación Orientada a Objetos
$conn -> close();

// 2. PDO (Esto no se va a usar)
try {

    $conn = new PDO("mysql:host= $servername; dbname = $dbname", $username, $password, $dbname);

    // 2.1. Checkear (comprobar) la conexión
    // a) Vesiones anteriores a PHP 8.0
    $conn -> setAttribute(PDO::ATTR_ERRMODE, PDO::ATTR_ERRMODE_EXCEPTION);

    // b) Versiones iguales o posteriores a PHP 8.0
    $conn -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexión establecida correctamente :)";

    } catch (PDOException $e) {

    echo "Conexión fallida: " . $e -> getMessage();
}

$conn = null; // Cerrar la conexión

?>