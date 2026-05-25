<?php
$host = "localhost";
$user = "root";
$pass = "Hola";
$db   = "pedidos_db";

$fecha = date("Y-m-d_H-i-s");
$carpeta = "respaldos/";

if (!file_exists($carpeta)) {
    mkdir($carpeta, 0777, true);
}

$archivo = $carpeta . "auto_" . $fecha . ".sql";

$mysqldump = "C:\\xampp\\mysql\\bin\\mysqldump.exe";

$comando = "\"$mysqldump\" --user=$user --password=$pass $db > $archivo";

system($comando);
?>