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

// II. Crear conexión con mysql
// Programación Orientada a Objetos (POO)
$conn = new mysqli($servername, $username, $password, $dbname);

// 1.1. Checkear (comprobar) la conexión
if($conn -> connect_error) {
    die ("Conexión fallida: " . $conn -> connect_error);
}
echo "Conexión establecida correctamente:)";

// III. Crear base de datos
$sql = "CREATE DATABASE dbname";
if($conn-> query($sql == TRUE)) {
    echo "Base de datos creada correctamente :)";

} else {
    echo "Error: No se puede crear la base de datos :'(";
}

// IV. Cerrar la conexión
$conn -> close();
?>