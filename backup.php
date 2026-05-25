<?php
$host = "localhost";
$user = "root";
$pass = "Hola"; 
$db   = "pedidos_db";


$fecha = date("Y-m-d_H-i-s");


$carpeta = "respaldos/";

// Crear carpeta si no existe
if (!file_exists($carpeta)) {
    mkdir($carpeta, 0777, true);
}

$archivo = $carpeta . "backup_" . $fecha . ".sql";

$mysqldump = "C:\\xampp\\mysql\\bin\\mysqldump.exe";

$comando = "\"$mysqldump\" --user=$user --password=$pass $db > $archivo";

system($comando);

header('Content-Type: application/sql');
header('Content-Disposition: attachment; filename=' . basename($archivo));
readfile($archivo);
exit;
?>