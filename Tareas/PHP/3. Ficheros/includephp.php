
<?php

/*

Las funciones include y require cogen:
todo el texto,código y marcado que existe en un archivo
y lo insertan en el archivo que lo llama
utilizando la funcion include o require
Ambas funciones, tienen el mismo comportamiento,
excepto en caso de fallo:

- include: generará una advertencia (E_WARNING),
           pero el script continuará
           Es útil para añadir archivos con:
           - Cabecera
           - Menú de navegación
           - Pie de página
- require: producirá un error fatal (E_ERROR)
            y el script se detendrá
            Es recomendable para:
            - Archivos de configuración
            - Conexiones a bases de datos           
*/

    include 'pie.php';

?>