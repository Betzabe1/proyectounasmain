<?php

$dns = "mysql:host=localhost;dbname=studio_nails;charset=utf8mb4";
$password = "";
$username = "root";



try {
    $conexion = new PDO($dns,$username,$password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("ERROR DE CONEXION".$e->getMessage());
}

?>