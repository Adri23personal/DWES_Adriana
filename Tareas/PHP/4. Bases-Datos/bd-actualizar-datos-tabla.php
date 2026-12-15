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

// III. Actualizar datos en tabla
$sql = "UPDATE users SET email = 'nuevo@email.es' WHERE id='1'";

// Comprobación
if($conn-> query($sql == TRUE)) {
    echo "Tabla creada correctamente :)";

} else {
    echo "Error: No se puede crear la tabla :'(";
}

// IV. Cerrar la conexión
$conn -> close();
?>