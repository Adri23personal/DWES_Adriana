<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fecha de inicio y final</title>
</head>
<body>
   
    <?php
    // Días de clase antes de las vacaciones de Navidad
     $fechainicio = strtotime("Tuesday");
     $fechafin = strtotime("+5 week", $fechainicio);
     // Imprimimos las fechas:
     while($fechainicio < $fechafin) {
        echo date("d M", $fechainicio)."<br>";
        $fechainicio = strtotime("+1 week", $fechainicio);
     }
    ?>

</body>
</html>